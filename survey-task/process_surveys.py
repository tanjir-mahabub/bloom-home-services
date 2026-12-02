"""Generate Bloom survey follow-up reports. Always dry-run; no SMS is sent."""

import argparse
import csv
import re
from collections import defaultdict
from datetime import date, datetime
from decimal import Decimal, InvalidOperation
from pathlib import Path

TODAY = date(2026, 12, 1)
BASE = Path(__file__).resolve().parent
REQUIRED = {
    "response_id", "client_id", "client_name", "region", "support_partner",
    "mobile", "email", "nps_score", "csat_score", "survey_completed",
    "survey_sent_date", "last_sms_sent_date", "sms_opt_out", "comment",
}


def parse_date(value):
    for fmt in ("%Y-%m-%d", "%d/%m/%Y", "%Y/%m/%d"):
        try:
            return datetime.strptime(value, fmt).date()
        except ValueError:
            continue
    return None


def parse_score(value, minimum, maximum):
    try:
        number = Decimal(value)
        if number.is_finite() and minimum <= number <= maximum:
            if number == number.to_integral_value():
                return int(number)
    except InvalidOperation:
        pass
    return None


def parse_flag(value):
    value = value.casefold()
    if value in {"y", "yes", "true", "1"}:
        return True
    if value in {"n", "no", "false", "0"}:
        return False
    return None


def normalize_mobile(value):
    if not re.fullmatch(r"\+?[0-9\s().-]+", value):
        return None
    digits = re.sub(r"[\s().-]", "", value)
    if digits.startswith("+61"):
        digits = digits[3:]
    elif digits.startswith("61"):
        digits = digits[2:]
    elif digits.startswith("0"):
        digits = digits[1:]
    if re.fullmatch(r"4[0-9]{8}", digits):
        return "+61" + digits
    return None


def audit_event(audit, row, action, reason):
    audit.append((row["line"], row["response_id"], row["client_id"], action, reason))


def load_rows(path, audit):
    rows = []
    with path.open(encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        if not REQUIRED.issubset(reader.fieldnames or []):
            raise ValueError("Input CSV is missing required columns")
        for raw in reader:
            if None in raw or any(raw[key] is None for key in REQUIRED):
                raise ValueError(f"Malformed CSV record ending at line {reader.line_num}")
            row = {key: raw[key].strip() for key in REQUIRED}
            row["line"] = reader.line_num
            trimmed = sorted(key for key in REQUIRED if raw[key] != row[key])
            if trimmed:
                audit_event(audit, row, "changed", "Trimmed whitespace: " + ", ".join(trimmed))
            if not row["client_id"]:
                audit_event(audit, row, "dropped", "Missing client ID")
                continue
            partner = row["support_partner"].title() or "Unknown partner"
            if partner != row["support_partner"]:
                audit_event(audit, row, "changed", "Canonical support partner name")
            row["support_partner"] = partner
            for key, lo, hi in (("nps_score", 0, 10), ("csat_score", 1, 5)):
                value = row[key]
                row[key] = parse_score(value, lo, hi)
                if value and row[key] is None:
                    audit_event(audit, row, "excluded metric", f"Invalid {key}; not counted in metric")
                elif value and value != str(row[key]):
                    audit_event(audit, row, "changed", f"Normalized {key} to integer")
            for key in ("survey_completed", "sms_opt_out"):
                value = row[key]
                row[key] = parse_flag(value)
                if row[key] is None:
                    audit_event(audit, row, "flagged", f"Missing or unknown {key}")
                elif value != ("Y" if row[key] else "N"):
                    audit_event(audit, row, "changed", f"Normalized {key}")
            for key in ("survey_sent_date", "last_sms_sent_date"):
                value = row[key]
                parsed = parse_date(value)
                row[key + "_invalid"] = bool(value and (parsed is None or parsed > TODAY))
                row[key] = parsed
                if row[key + "_invalid"]:
                    audit_event(audit, row, "flagged", f"Invalid or future {key}")
                elif parsed and value != parsed.isoformat():
                    audit_event(audit, row, "changed", f"Normalized {key} to ISO format")
            value = row["mobile"]
            row["mobile"] = normalize_mobile(value)
            if row["mobile"] is None:
                audit_event(audit, row, "flagged", "Missing or invalid Australian mobile")
            elif value != row["mobile"]:
                audit_event(audit, row, "changed", "Normalized mobile to +61 format")
            row["has_scores"] = any(row[key] is not None for key in ("nps_score", "csat_score"))
            row["responded"] = row["survey_completed"] is True or row["has_scores"]
            if row["has_scores"] and row["survey_completed"] is not True:
                audit_event(audit, row, "flagged", "Scores present without confirmed completion; counted as response, SMS blocked")
            rows.append(row)
    return rows


def latest_key(row):
    sent = row["survey_sent_date"]
    if row["survey_sent_date_invalid"]:
        sent = None
    match = re.search(r"[0-9]+$", row["response_id"])
    return (sent or date.min, int(match.group()) if match else -1, row["line"])


def deduplicate(rows, audit):
    groups = defaultdict(list)
    for row in rows:
        groups[row["client_id"]].append(row)
    latest = []
    for client_id in sorted(groups):
        group = groups[client_id]
        selected = max(group, key=latest_key)
        latest.append(selected)
        for row in group:
            if row is not selected:
                audit_event(audit, row, "dropped", f"Duplicate client; retained {selected['response_id']} at line {selected['line']}")
    return latest


def metric_row(partner, rows):
    nps = [r["nps_score"] for r in rows if r["nps_score"] is not None]
    csat = [r["csat_score"] for r in rows if r["csat_score"] is not None]
    return {
        "support_partner": partner,
        "response_count": sum(r["responded"] for r in rows),
        "nps": f"{100 * (sum(s >= 9 for s in nps) - sum(s <= 6 for s in nps)) / len(nps):.2f}" if nps else "",
        "csat_percent": f"{100 * sum(s >= 4 for s in csat) / len(csat):.2f}" if csat else "",
        "nps_valid_count": len(nps),
        "csat_valid_count": len(csat),
    }


def ticket_reasons(row):
    reasons = []
    if row["nps_score"] is not None and row["nps_score"] <= 6:
        reasons.append("NPS detractor (0-6)")
    if row["csat_score"] is not None and row["csat_score"] <= 2:
        reasons.append("Low CSAT (1-2)")
    return reasons


def sms_exclusions(row):
    reasons = []
    if row["survey_completed"] is not False:
        reasons.append("Survey completed or completion unknown")
    if row["has_scores"]:
        reasons.append("Survey scores already present")
    if row["sms_opt_out"] is not False:
        reasons.append("Opted out or opt-out status unknown")
    if not row["mobile"]:
        reasons.append("Invalid or missing Australian mobile")
    last = row["last_sms_sent_date"]
    if row["last_sms_sent_date_invalid"]:
        reasons.append("Invalid or future last SMS date")
    elif last and (TODAY - last).days < 7:
        reasons.append("SMS sent less than 7 days ago")
    sent = row["survey_sent_date"]
    if row["survey_sent_date_invalid"] or sent is None:
        reasons.append("Missing, invalid or future survey sent date")
    elif (TODAY - sent).days < 3:
        reasons.append("Survey sent less than 3 days ago")
    return reasons


def write_csv(path, fields, rows):
    with path.open("w", encoding="utf-8", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=fields)
        writer.writeheader()
        writer.writerows(rows)


def write_audit(path, audit, raw_count, latest_count, ticket_count, sms_count):
    def escape(value):
        return str(value).replace("|", "\\|").replace("\n", " ").replace("\r", " ")
    lines = [
        "# Data Quality Report", "", f"Reference date: {TODAY.isoformat()}",
        "", "Mode: dry-run only. No SMS messages or tickets were sent/created externally.",
        "", f"- Source records: {raw_count}", f"- Unique retained clients: {latest_count}",
        f"- Dropped records: {raw_count - latest_count}", f"- Ticket candidates: {ticket_count}",
        f"- SMS candidates: {sms_count}", "", "## Row-level decisions", "",
        "A row can have multiple entries. Line numbers refer to the source CSV (header is line 1).",
        "", "| Source line | Response ID | Client ID | Action | Reason |",
        "|---:|---|---|---|---|",
    ]
    for entry in sorted(audit, key=lambda item: item[0]):
        lines.append("| " + " | ".join(map(escape, entry)) + " |")
    path.write_text("\n".join(lines) + "\n", encoding="utf-8")


def process(input_path, output_dir):
    audit = []
    rows = load_rows(input_path, audit)
    raw_count = len(rows) + sum(event[3] == "dropped" for event in audit)
    latest = deduplicate(rows, audit)
    partners = defaultdict(list)
    tickets = []
    sms = []
    for row in latest:
        partners[row["support_partner"]].append(row)
        if not row["responded"]:
            audit_event(audit, row, "excluded summary response", "No confirmed completion or valid scores")
        for key in ("nps_score", "csat_score"):
            if row[key] is None:
                audit_event(audit, row, "excluded metric", f"No valid {key} for denominator")
        reasons = ticket_reasons(row)
        if reasons:
            ticket = {key: row[key] for key in ("response_id", "client_id", "client_name", "support_partner", "nps_score", "csat_score")}
            ticket["reason"] = "; ".join(reasons)
            tickets.append(ticket)
        else:
            audit_event(audit, row, "excluded ticket", "Neither valid score triggers follow-up")
        reasons = sms_exclusions(row)
        if reasons:
            audit_event(audit, row, "excluded SMS", "; ".join(reasons))
        else:
            sms.append({key: row[key] for key in ("client_id", "client_name", "mobile")})
    summary = [metric_row(name, partners[name]) for name in sorted(partners)]
    summary.append(metric_row("Overall", latest))
    output_dir.mkdir(parents=True, exist_ok=True)
    write_csv(output_dir / "summary.csv", list(summary[0]), summary)
    write_csv(output_dir / "tickets.csv", ["response_id", "client_id", "client_name", "support_partner", "nps_score", "csat_score", "reason"], tickets)
    write_csv(output_dir / "sms_list.csv", ["client_id", "client_name", "mobile"], sms)
    write_audit(output_dir / "data_quality_report.md", audit, raw_count, len(latest), len(tickets), len(sms))
    print(f"DRY-RUN | Reference date: {TODAY.isoformat()}")
    print(f"Source records: {raw_count} | Unique clients: {len(latest)} | Dropped: {raw_count - len(latest)}")
    print(f"Responses: {summary[-1]['response_count']} | NPS: {summary[-1]['nps']} | CSAT: {summary[-1]['csat_percent']}%")
    print(f"Ticket candidates: {len(tickets)} | SMS candidates: {len(sms)}")
    print(f"Reports saved in {output_dir}")
    print("No SMS sent. No external tickets created.")
    return summary, tickets, sms


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--input", type=Path, default=BASE / "survey_responses.csv")
    parser.add_argument("--output-dir", type=Path, default=BASE)
    args = parser.parse_args()
    process(args.input, args.output_dir)
