# Bloom — Survey Follow-up Script

Processes the supplied fictional survey CSV and generates dry-run follow-up reports. Reference date: **2026-12-01**. Python standard library only; no external services or credentials.

## Run

From the repository root (Windows PowerShell, using the existing virtual environment):

```powershell
.\.venv\Scripts\python.exe survey-task/process_surveys.py
.\.venv\Scripts\python.exe -m unittest discover -s survey-task -p "test_*.py" -v
```

On macOS/Linux use `python3` (or `.venv/bin/python`) in place of the Windows Python executable.

The input and output directories default to the script's directory, independently of the working directory. Optional `--input PATH` and `--output-dir PATH` arguments allow alternative input and output locations. The input CSV is not modified. Running the script again replaces the generated reports.

## Outputs

- `summary.csv`: NPS, CSAT percentage (4–5), response count and valid score denominators for each partner and overall.
- `tickets.csv`: one candidate per retained response with NPS 0–6 or CSAT 1–2, with both reasons if applicable.
- `sms_list.csv`: client ID, client name and normalized Australian mobile in +61 format.
- `data_quality_report.md`: source line numbers, response/client IDs and reasons for row changes, drops, flagged values and exclusions from each output or metric.

The script always operates in dry-run mode. It does not send SMS messages, create external tickets, call a CRM, or connect to any network service.

## Assumptions and business rules

- There is no response timestamp. `survey_sent_date` is used as the latest-response proxy, followed by the numeric suffix of `response_id` and then source line number to break ties. Invalid or absent survey dates rank before valid dates. Deduplication uses client ID, not name or mobile.
- A retained client is counted as a response if completion is confirmed or at least one valid score exists. The contradictory scored-but-incomplete record is included in the metrics and blocked from SMS. A completed survey with no valid scores would count as a response but not enter score denominators.
- NPS and CSAT use independent denominators. Only integral scores within the stated ranges are valid; `4.0` is accepted as 4. Missing or invalid scores are excluded from the corresponding metric. If no valid scores exist, that metric is blank. Overall metrics are calculated from all retained records, not from an average of partner percentages.
- Support partner names are trimmed and title-cased, consolidating the supplied spelling/casing variations.
- Dates are parsed as ISO, day/month/year or year/month/day; dates after the reference date block SMS when relevant. A blank last-SMS date means no recorded SMS. Exactly seven days since the last SMS and exactly three days since survey delivery satisfy the boundaries.
- SMS requires explicit non-opt-out and incomplete flags. Blank/unrecognized opt-out or completion flags block SMS conservatively. Yes/no, true/false and 1/0 are accepted case-insensitively. A valid score on an incomplete survey also blocks SMS.
- Mobile validation is structural, not a carrier or ownership lookup. Local 04 numbers, +61/61 formats and unambiguous missing-leading-zero mobile numbers are normalized to +614 followed by eight digits. Landlines and malformed numbers are excluded. Treat mobile fields as text when opening CSVs in spreadsheet software.
- The retained latest row is used for each client's rules. Multiple clients sharing a destination number are not merged because the brief specifies client-level counting. A production sender would additionally reconcile consent across records, validate number ownership and prevent duplicate sends across shared destinations.

## Verification on the supplied CSV

The implementation was executed on the original 182-record input; 175 unique clients remained after dropping 7 duplicate records.

| Metric            | Result |
| ----------------- | -----: |
| Support partners  |      6 |
| Response count    |    112 |
| Valid NPS scores  |    109 |
| Valid CSAT scores |    112 |
| Overall NPS       |  36.70 |
| Overall CSAT      | 69.64% |
| Ticket candidates |     25 |
| SMS candidates    |     27 |

Nine offline regression tests cover score and date parsing, flag and mobile normalization, metric denominators, ticket OR logic, deduplication, SMS exclusions and date boundaries, and the original dataset. All nine passed in the verification environment. Run them locally before submission.

These results reflect the documented conservative treatment of ambiguous data. The script is an assessment reporting tool, not an automated messaging system.
