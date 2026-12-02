# AI Usage and Human Verification

## AI Tools Used

ChatGPT was used throughout this assessment for:

- Requirements analysis and implementation planning.
- Architecture and design discussions.
- Code generation and implementation guidance.
- Security review and debugging assistance.
- Regression test design.
- Documentation drafting and review.

Google Gemini was used as a runtime AI provider
for the Part 2 assistant.

An OpenAI provider adapter was also implemented,
but live OpenAI requests were not tested.

AI assistance did not replace local execution,
review of observed results or human engineering
decisions.

## Part 1 — WordPress Intake Plugin

AI assistance was used to review the supplied plugin,
identify security and data integrity problems,
and develop corrective implementations.

Areas included:

- Form validation and conditional funding selection.
- Capability checks and nonce verification.
- Database query safety and output escaping.
- CSV formula injection mitigation.
- Phone number preservation and schema migration.
- CRM and email failure handling.

### Human Verification

Verification included local PHP syntax checks,
WordPress database inspection, test fixture execution,
and phone number preservation checks.

The verification report distinguishes completed tests
from checks that were not independently confirmed.

See docs/plugin-verification.md.

## Part 2 — AI Assistant

AI assistance was used for architecture planning,
provider integration, callback validation, safety
guardrails, regression test design and documentation.

The implementation uses structured topic classification
and approved knowledge-grounded responses instead of
unrestricted generation of business information.

### Human Verification

Implementation guidance was executed in the local
Python environment.

Verification included live Gemini requests, HubSpot
contact creation and updates, browser testing, offline
regression tests and the supplied assessment questions.

### Example of an AI-Assisted Implementation Issue

The initial configuration recommended the
gemini-2.5-flash-lite model.

Live API testing showed that the model was unavailable
to the configured account. The API returned a 404
response.

The configuration was updated to gemini-3.5-flash-lite
and verified using an independent API request before
testing the complete assistant.

This demonstrated why generated configuration guidance
must be checked against actual provider responses.

Another issue occurred when the initial welcome
message preserved indentation from the HTML markup.
Browser screenshots exposed the problem, and the
message markup and CSS were corrected.

### Verification Outcome

- Offline regression tests: 20/20 passed.
- Mock assessment tests: 10/10 passed.
- Live CRM assessment tests: 10/10 passed.

The final responses were reviewed against the supplied
assessment expectations.

See ai-agent/test_results.md.

## Part 3 — Survey Processing

AI assistance was used to translate the assessment
requirements into deterministic processing rules,
develop the Python script and design regression tests.

Particular attention was given to:

- Deduplication without a response timestamp.
- Independent NPS and CSAT denominators.
- Ticket eligibility using OR conditions.
- SMS consent and eligibility rules.
- Australian mobile number normalization.
- Data quality reporting and ambiguous values.

### Human Verification

The implementation was evaluated using the supplied
182-record dataset.

The documented results include 175 unique clients,
25 ticket candidates and 27 SMS candidates.

Nine offline regression tests passed in the
verification environment.

Assumptions are documented rather than silently
discarding or inventing data.

See survey-task/README.md.

## Part 4 — WordPress Theme

AI assistance was used for theme architecture,
template implementation, responsive CSS,
content management, structured data and documentation.

An initial template approach rendered the intake
shortcode directly from PHP.

During review, I chose to move the form placement
into the native Gutenberg Shortcode block.

This allows editors to manage page content without
changing PHP and removes the theme's direct dependency
on the plugin's internal asset-loading function.

### Human Verification

The theme was activated and evaluated locally
using WordPress and browser developer tools.

Seven DOM checks passed:

- Exactly one H1.
- Exactly one intake form.
- Five FAQ items.
- Callback anchor present.
- Meta description present.
- JSON-LD present.
- No horizontal overflow in the tested viewport.

Desktop and mobile Lighthouse audits were performed.
The initial desktop NO_FCP failure was addressed
by repeating the audit.

The successful desktop audit reported Performance 100.

Final audit reports and mobile layout evidence are
included in bloom-theme/evidence/.

These checks do not establish complete accessibility,
security or production readiness.

## Engineering Decisions

The assessment prioritizes practical implementations
and maintainability over unnecessary infrastructure.

The following decisions were made during development:

- Reuse the existing WordPress intake plugin.
- Use native WordPress editing features.
- Keep the AI knowledge base small and controlled.
- Use provider adapters without a vector database.
- Keep survey processing deterministic and offline.
- Avoid inventing missing business information.
- Preserve meaningful incremental Git commits.

## Verification Approach

AI-generated recommendations were treated as
implementation proposals rather than authoritative facts.

Verification methods included:

- PHP syntax checks.
- Local WordPress execution.
- Database inspection.
- Python regression tests.
- Live external API requests.
- Browser developer tools.
- DOM inspection.
- Lighthouse audits.
- Review of generated reports and documentation.

Known limitations and unconfirmed checks are
documented in the relevant project files.

I am responsible for understanding, explaining
and maintaining the submitted implementation.
