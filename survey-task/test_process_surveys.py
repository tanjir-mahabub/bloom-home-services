"""Offline tests for the survey business rules."""
import csv
import tempfile
import unittest
from datetime import date
from pathlib import Path

from process_surveys import (
    TODAY, deduplicate, metric_row, normalize_mobile, parse_date,
    parse_flag, parse_score, process, sms_exclusions, ticket_reasons,
)


class SurveyTests(unittest.TestCase):
    def test_scores(self):
        for value, low, high, expected in [
            ("0", 0, 10, 0), ("10", 0, 10, 10), ("11", 0, 10, None),
            ("N/A", 0, 10, None), ("", 0, 10, None), ("NaN", 0, 10, None),
            ("4.0", 1, 5, 4), ("3.5", 1, 5, None), ("0", 1, 5, None),
        ]:
            with self.subTest(value=value, low=low, high=high):
                self.assertEqual(parse_score(value, low, high), expected)

    def test_dates(self):
        for value in ("2026-11-06", "06/11/2026", "2026/11/06"):
            self.assertEqual(parse_date(value), date(2026, 11, 6))
        self.assertIsNone(parse_date("31/11/2026"))
        self.assertIsNone(parse_date(""))

    def test_flags(self):
        for value in ("Y", "y", "Yes", "yes", "TRUE", "1"):
            self.assertIs(parse_flag(value), True)
        for value in ("N", "no", "False", "0"):
            self.assertIs(parse_flag(value), False)
        self.assertIsNone(parse_flag(""))

    def test_mobile(self):
        for value in ("0491 570 156", "0491570156", "+61 491 570 156", "61491570156", "491570156"):
            self.assertEqual(normalize_mobile(value), "+61491570156")
        for value in ("", "04915", "(08) 5550 1234", "+1 491 570 156", "abc0491570156"):
            self.assertIsNone(normalize_mobile(value))

    def test_metric_denominators(self):
        rows = [dict(nps_score=10, csat_score=4, responded=True),
                dict(nps_score=0, csat_score=None, responded=True),
                dict(nps_score=7, csat_score=2, responded=True),
                dict(nps_score=None, csat_score=5, responded=True),
                dict(nps_score=None, csat_score=None, responded=False)]
        result = metric_row("Overall", rows)
        self.assertEqual(result["response_count"], 4)
        self.assertEqual(result["nps"], "0.00")
        self.assertEqual(result["csat_percent"], "66.67")
        self.assertEqual(result["nps_valid_count"], 3)
        self.assertEqual(result["csat_valid_count"], 3)
        self.assertEqual(metric_row("Empty", [rows[-1]])["nps"], "")

    def test_ticket_or_rule(self):
        self.assertEqual(len(ticket_reasons(dict(nps_score=6, csat_score=2))), 2)
        self.assertEqual(len(ticket_reasons(dict(nps_score=0, csat_score=None))), 1)
        self.assertEqual(len(ticket_reasons(dict(nps_score=None, csat_score=1))), 1)
        self.assertEqual(ticket_reasons(dict(nps_score=7, csat_score=3)), [])

    def test_latest_response(self):
        older = dict(client_id="C1", response_id="R1", line=2,
                     survey_sent_date=date(2026, 11, 1), survey_sent_date_invalid=False)
        newer = dict(older, response_id="R2", line=3, survey_sent_date=date(2026, 11, 2))
        duplicate = dict(newer, line=4)
        audit = []
        self.assertEqual(deduplicate([newer, older, duplicate], audit), [duplicate])
        self.assertEqual(len(audit), 2)
        self.assertTrue(all(event[3] == "dropped" for event in audit))

    def test_sms_boundaries_and_exclusions(self):
        row = dict(survey_completed=False, has_scores=False, sms_opt_out=False,
                   mobile="+61491570156", last_sms_sent_date=date(2026, 11, 24),
                   last_sms_sent_date_invalid=False, survey_sent_date=date(2026, 11, 28),
                   survey_sent_date_invalid=False)
        self.assertEqual(TODAY, date(2026, 12, 1))
        self.assertEqual(sms_exclusions(row), [])
        self.assertEqual(sms_exclusions(dict(row, last_sms_sent_date=None)), [])
        for change in [dict(survey_completed=True), dict(survey_completed=None),
                       dict(has_scores=True), dict(sms_opt_out=True), dict(sms_opt_out=None),
                       dict(mobile=None), dict(last_sms_sent_date=date(2026, 11, 25)),
                       dict(last_sms_sent_date_invalid=True), dict(survey_sent_date=None),
                       dict(survey_sent_date=date(2026, 11, 29)),
                       dict(survey_sent_date_invalid=True)]:
            with self.subTest(change=change):
                self.assertTrue(sms_exclusions(dict(row, **change)))

    def test_original_dataset(self):
        source = Path(__file__).resolve().with_name("survey_responses.csv")
        with tempfile.TemporaryDirectory() as tmp:
            output = Path(tmp)
            summary, tickets, sms = process(source, output)
            self.assertEqual(len(summary), 7)
            self.assertEqual(summary[-1], dict(support_partner="Overall", response_count=112,
                             nps="36.70", csat_percent="69.64", nps_valid_count=109,
                             csat_valid_count=112))
            self.assertEqual(len(tickets), 25)
            self.assertEqual(len(sms), 27)
            for records in (tickets, sms):
                self.assertEqual(len(records), len({r["client_id"] for r in records}))
            self.assertTrue(all(r["mobile"].startswith("+614") and len(r["mobile"]) == 12 for r in sms))
            report = (output / "data_quality_report.md").read_text(encoding="utf-8")
            self.assertIn("Dropped records: 7", report)
            self.assertIn("R1130", report)
            self.assertIn("No SMS messages", report)
            for filename, expected in (("summary.csv", 7), ("tickets.csv", 25), ("sms_list.csv", 27)):
                with (output / filename).open(newline="", encoding="utf-8") as handle:
                    self.assertEqual(len(list(csv.DictReader(handle))), expected)


if __name__ == "__main__":
    unittest.main()
