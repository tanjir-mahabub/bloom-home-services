# Bloom Home Services

Senior Web Engineer Final Round Assessment — TopPage AI

This repository contains the implementation of four
assessment tasks for the fictional Bloom Home Services
business.

The solutions focus on security, maintainability,
accessibility, reliable integrations, data quality
and practical engineering decisions.

## Assessment Deliverables

| Part | Deliverable                              | Documentation                    |
| ---- | ---------------------------------------- | -------------------------------- |
| 1    | WordPress Intake Plugin                  | [README](bloom-intake/README.md) |
| 2    | AI Assistant and HubSpot Integration     | [README](ai-agent/README.md)     |
| 3    | Survey Processing and Follow-up Reports  | [README](survey-task/README.md)  |
| 4    | Custom WordPress Theme, SEO, AEO and GEO | [README](bloom-theme/README.md)  |

All four implementations are integrated into the main
branch. Individual documentation describes setup,
verification, assumptions and known limitations.

## Repository Structure

```text
bloom-home-services/
├── bloom-intake/    # Part 1: WordPress intake plugin
├── ai-agent/        # Part 2: AI assistant
├── survey-task/     # Part 3: Survey processing
├── bloom-theme/     # Part 4: Custom WordPress theme
├── docs/            # Supporting verification documentation
├── AI.md            # AI usage and human verification
└── README.md        # Project overview
```

## Technology Stack

- PHP 8.1+
- WordPress
- Python 3.13
- FastAPI
- Pydantic
- Google Gemini API
- OpenAI API adapter
- HubSpot CRM API
- MySQL
- HTML, CSS and vanilla JavaScript
- Native Gutenberg blocks
- Git and GitHub
- Lighthouse

## Part 1 — WordPress Intake Plugin

The supplied plugin was reviewed and corrected for
security, data integrity, conditional funding selection
and integration reliability.

Key changes include:

- Secure form processing and server-side validation.
- Conditional funding type selection.
- Phone number preservation and database migration.
- Administrative capability and nonce checks.
- Escaped administrative output and safe database queries.
- Protected CSV export with formula injection mitigation.
- Local enquiry persistence before external integrations.
- Configurable HubSpot and email integrations.

### Quick Start

1. Copy `bloom-intake` into `wp-content/plugins/`.
2. Activate Bloom Intake Form.
3. Add the `[bloom_intake]` shortcode to a page.
4. Configure the integration credentials as documented.

See:

- [Plugin setup](bloom-intake/README.md)
- [Change log](bloom-intake/CHANGELOG.md)
- [Verification report](docs/plugin-verification.md)

## Part 2 — AI Assistant and HubSpot CRM

A knowledge-grounded assistant that answers visitor
questions using the supplied Bloom knowledge base.

Features include:

- Structured AI topic classification.
- Approved knowledge-grounded responses.
- Emergency, medical and privacy safeguards.
- Common prompt injection detection.
- Callback information collection.
- HubSpot contact creation and updates.
- Responsive web interface and CLI.
- Configurable Gemini and OpenAI provider adapters.

### Quick Start

From the repository root using Windows PowerShell:

```powershell
python -m venv .venv

.\.venv\Scripts\python.exe -m pip install -r ai-agent/requirements.txt

Copy-Item ai-agent/.env.example ai-agent/.env
```

Configure the AI provider and HubSpot settings in
`ai-agent/.env` before running:

```powershell
.\.venv\Scripts\python.exe -m uvicorn main:app --app-dir ai-agent --host 127.0.0.1 --port 8000
```

Open http://127.0.0.1:8000.

Mock CRM mode is available for testing without
writing to HubSpot.

### Verification

- Offline regression tests: 20/20 passed.
- Assessment questions with mock CRM: 10/10 passed.
- Assessment questions with live CRM: 10/10 passed.
- Live Gemini API requests verified.
- HubSpot contact creation and updates verified.

See:

- [Assistant setup](ai-agent/README.md)
- [Assessment test results](ai-agent/test_results.md)

## Part 3 — Survey Processing

A deterministic Python script processes the supplied
survey dataset and generates follow-up reports.

Features include:

- Latest-response deduplication.
- NPS and CSAT calculations.
- Partner-level and overall summaries.
- Support ticket candidate identification.
- SMS eligibility and mobile normalization.
- Data quality reporting.
- Dry-run operation without external side effects.

### Quick Start

From the repository root, using the existing Python
virtual environment:

```powershell
.\.venv\Scripts\python.exe survey-task/process_surveys.py
```

Run the regression tests:

```powershell
.\.venv\Scripts\python.exe -m unittest discover -s survey-task -p "test_*.py" -v
```

The survey script uses the Python standard library
and does not require external dependencies.

### Results

| Metric                    |     Result |
| ------------------------- | ---------: |
| Input records             |        182 |
| Unique clients            |        175 |
| Duplicate records removed |          7 |
| Response count            |        112 |
| Overall NPS               |      36.70 |
| Overall CSAT              |     69.64% |
| Ticket candidates         |         25 |
| SMS candidates            |         27 |
| Regression tests          | 9/9 passed |

Generated reports:

- `summary.csv`
- `tickets.csv`
- `sms_list.csv`
- `data_quality_report.md`

No SMS messages are sent and no external tickets
are created.

See [Survey documentation](survey-task/README.md).

## Part 4 — Custom WordPress Theme

A lightweight, mobile-first theme for the Bloom
Get Started page.

Features include:

- Editable business settings through the Customizer.
- Dynamic hero content and Featured Image support.
- Native Gutenberg introduction and shortcode blocks.
- Reuse of the Part 1 intake plugin.
- Editable FAQs and SEO meta description.
- Organization and FAQPage structured data.
- Accessible typography, focus styles and click-to-call links.
- Optimized local hero illustration.
- No third-party page builder dependency.

### Quick Start

1. Copy `bloom-theme` into `wp-content/themes/`.
2. Activate the theme and Bloom Intake Form plugin.
3. Create or edit the Get Started page.
4. Assign the Bloom Get Started template.
5. Configure the page content using the theme README.
6. Set the page as the static homepage if desired.

See:

- [Theme setup](bloom-theme/README.md)
- [SEO, AEO and GEO decisions](bloom-theme/SEO-AEO.md)
- [Verification evidence](bloom-theme/evidence/README.md)
- [Mobile page screenshot](bloom-theme/evidence/mobile.jpg)
- [Mobile Lighthouse screenshot](bloom-theme/evidence/lighthouse-mobile.jpg)
- [Desktop Lighthouse screenshot](bloom-theme/evidence/lighthouse-desktop.jpg)
- [Mobile Lighthouse report](bloom-theme/evidence/lighthouse-mobile.html)
- [Desktop Lighthouse report](bloom-theme/evidence/lighthouse-desktop.html)

## Security and Configuration

API credentials must be supplied through local
configuration or environment variables.

Use fictional assessment data and dedicated test
accounts for external integration testing.

Do not commit API keys, access tokens, local `.env`
files or production customer data.

The survey script does not require credentials
or network access.

## Assumptions and Limitations

- Bloom Home Services is a fictional business.
- The supplied knowledge base is authoritative for
  Bloom's business information.
- No verified office street address was supplied.
- The assistant uses a small approved knowledge base
  without unnecessary vector database infrastructure.
- OpenAI is supported as an optional provider but was
  not tested with live OpenAI credentials.
- Phone-based CRM matching is not an atomic upsert.
- Survey response dates and ambiguous data are handled
  using the documented assumptions.
- WordPress page content and settings require the
  documented setup steps on a fresh installation.
- Local Lighthouse results are laboratory measurements,
  not production field data.

Individual READMEs and verification documents provide
additional limitations and outstanding checks.

## AI Usage

AI assistance was used during requirements analysis,
technical planning, implementation, debugging, testing
and documentation.

See [AI.md](AI.md) for the tools used, examples of
AI-assisted implementation issues and human verification.

## Development Time

**Estimated total active working time: approximately
9 hours, excluding personal breaks.**

Development took place on 2 December 2026, between
approximately 12:00 PM and 10:45 PM.

The estimate includes requirements analysis, technical
planning, architectural decisions, implementation,
integration configuration, debugging, testing,
documentation and Git version control.

At least 30 minutes was dedicated to planning and
evaluating technical approaches before implementing
each assessment task, accounting for approximately
two hours or more within the total working time.

Additional time was spent navigating the updated
HubSpot dashboard, locating the relevant configuration
options, setting up the developer test account and
verifying live CRM contact creation and updates.

The assessment's stated time budget was exceeded.
The additional time was spent on planning,
implementation, troubleshooting, verification
and documentation.

## Submission

The main branch contains all four assessment
implementations and supporting documentation.

The Git history preserves incremental implementation,
testing, documentation and integration milestones.

The demonstration recording is provided separately
with the assessment submission.
