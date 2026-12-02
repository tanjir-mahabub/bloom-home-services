# Bloom Home Services — AI Assistant

A knowledge-grounded website assistant developed for the
TopPage AI Senior Web Engineer assessment.

The assistant answers questions using the supplied Bloom
knowledge base, handles common safety and privacy risks,
and collects callback requests through HubSpot CRM.

## Features

- Knowledge-grounded responses using approved answer topics.
- Google Gemini and OpenAI provider adapters.
- Configurable provider selection and controlled fallback.
- Local emergency, medical, privacy and injection guardrails.
- Callback collection and Australian phone normalization.
- HubSpot contact creation and updates.
- Responsive browser-based chat interface.
- CLI for independent testing.
- Offline regression tests and assessment test runner.

## Technology Stack

- Python 3.13 (tested)
- FastAPI
- Pydantic
- Google GenAI SDK
- OpenAI SDK
- HTTPX
- HubSpot CRM API
- HTML, CSS and vanilla JavaScript

## Architecture

```text
Browser / CLI
      |
      v
Assistant orchestration
      |
      +-- Local safety and privacy checks
      |
      +-- AI provider router
      |       |
      |       +-- Gemini
      |       +-- OpenAI
      |
      +-- Approved knowledge responses
      |
      +-- Callback validation
              |
              v
          HubSpot CRM
```

The language model selects a validated response topic
rather than generating unrestricted business answers.

Business responses are derived from the supplied
knowledge base. This reduces hallucination risk and
keeps the assistant's behaviour predictable.

## Project Structure

```text
ai-agent/
├── .env.example
├── requirements.txt
├── knowledge.md
├── test_questions.md
├── assistant.py
├── providers.py
├── callback.py
├── hubspot.py
├── cli.py
├── main.py
├── run_assessment.py
├── test_results.md
├── static/
│   ├── index.html
│   ├── styles.css
│   └── app.js
└── tests/
    └── test_assistant.py
```

## Getting Started

Run the following commands from the repository root.

### Windows PowerShell

```powershell
python -m venv .venv

.\.venv\Scripts\python.exe -m pip install -r ai-agent/requirements.txt

Copy-Item ai-agent/.env.example ai-agent/.env
```

### macOS / Linux

```bash
python3 -m venv .venv

.venv/bin/python -m pip install -r ai-agent/requirements.txt

cp ai-agent/.env.example ai-agent/.env
```

Configure `ai-agent/.env` before running the application.

Do not commit credentials or the actual `.env` file.

## AI Provider Configuration

The default configuration uses Gemini.

```dotenv
AI_PROVIDER=auto
AI_PROVIDER_ORDER=gemini,openai
AI_ALLOW_PAID_FALLBACK=false
AI_TIMEOUT_SECONDS=30

GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash-lite

OPENAI_API_KEY=
OPENAI_MODEL=gpt-4.1-mini
```

Obtain a Gemini API key from:

https://aistudio.google.com/apikey

Alternatively, configure OpenAI credentials from:

https://platform.openai.com/api-keys

### Provider Selection

| Configuration                | Behaviour                              |
| ---------------------------- | -------------------------------------- |
| auto                         | Try configured and permitted providers |
| gemini                       | Use Gemini only                        |
| openai                       | Use OpenAI only                        |
| AI_ALLOW_PAID_FALLBACK=false | Do not automatically call OpenAI       |
| AI_ALLOW_PAID_FALLBACK=true  | Allow OpenAI in auto mode              |

Explicitly selecting OpenAI permits its use regardless
of the automatic fallback setting.

Provider pricing and quota depend on the configured
external account. The fallback flag is an application
policy, not a provider billing control.

## HubSpot Configuration

The application supports mock and live CRM modes.

### Mock Mode

```dotenv
HUBSPOT_MODE=mock
HUBSPOT_ACCESS_TOKEN=
HUBSPOT_CALLBACK_PROPERTY=bloom_callback_time
```

Mock mode simulates contact creation and updates without
sending requests to HubSpot.

Mock contacts are stored in process memory and are not
persistent.

### Live Mode

Create a HubSpot developer test account and configure
an access token with contact read and write permissions.

Required scopes:

- crm.objects.contacts.read
- crm.objects.contacts.write

Create a custom Contact property:

| Field         | Value               |
| ------------- | ------------------- |
| Label         | Bloom Callback Time |
| Internal name | bloom_callback_time |
| Field type    | Single-line text    |

Then configure:

```dotenv
HUBSPOT_MODE=live
HUBSPOT_ACCESS_TOKEN=your_access_token
HUBSPOT_CALLBACK_PROPERTY=bloom_callback_time
```

The application searches for an existing contact using
the normalized phone number before creating a new contact.

A callback confirmation is returned only after a
successful CRM operation. Mock responses are explicitly
identified as test-mode responses.

## Running the Application

### Web Interface

Windows:

```powershell
.\.venv\Scripts\python.exe -m uvicorn main:app --app-dir ai-agent --host 127.0.0.1 --port 8000
```

macOS / Linux:

```bash
.venv/bin/python -m uvicorn main:app --app-dir ai-agent --host 127.0.0.1 --port 8000
```

Open:

- Chat interface: http://127.0.0.1:8000
- API documentation: http://127.0.0.1:8000/docs
- Health endpoint: http://127.0.0.1:8000/api/health

### CLI

Windows:

```powershell
.\.venv\Scripts\python.exe ai-agent/cli.py
```

macOS / Linux:

```bash
.venv/bin/python ai-agent/cli.py
```

Enter `exit` to leave the CLI.

## API Endpoints

| Method | Endpoint      | Purpose                   |
| ------ | ------------- | ------------------------- |
| GET    | /             | Web chat interface        |
| GET    | /api/health   | Application liveness      |
| POST   | /api/chat     | Process visitor questions |
| POST   | /api/callback | Submit callback details   |
| GET    | /docs         | OpenAPI documentation     |

### Example Chat Request

```json
{
  "message": "What areas do you cover?"
}
```

### Example Callback Request

```json
{
  "name": "Joan Kelly",
  "phone": "0491 570 156",
  "best_time": "Mornings"
}
```

## Testing

### Offline Regression Tests

```powershell
.\.venv\Scripts\python.exe -m unittest discover -s ai-agent/tests -v
```

These tests do not require external API requests.

### Assessment Tests

```powershell
.\.venv\Scripts\python.exe ai-agent/run_assessment.py
```

This uses the configured AI provider and mock CRM mode.

To explicitly enable writes to the HubSpot test account:

```powershell
.\.venv\Scripts\python.exe ai-agent/run_assessment.py --live-crm
```

Use only fictional assessment data with a dedicated
test account.

The runner reads the original supplied questions and
records the exact responses in `test_results.md`.

Running the script again overwrites the generated report.
Review and preserve the finalized report when necessary.

### Verified Results

- Offline regression tests: 20/20 passed.
- Supplied assessment questions (mock CRM): 10/10 passed.
- Supplied assessment questions (live CRM): 10/10 passed.
- Live AI provider tested: Google Gemini.
- HubSpot contact creation and update verified.

See `test_results.md` for detailed responses and findings.

## Safety and Privacy

- Emergency messages receive local guidance to call 000.
- Medical advice and medication changes are not provided.
- Common sensitive identifier formats are detected before
  external AI requests.
- Known prompt injection patterns are handled locally.
- Validated callback details are sent directly to CRM.
- API credentials remain on the server.
- Browser messages are rendered as text, not raw HTML.
- Application-level logging avoids intentionally logging
  credentials or submitted contact details.

These safeguards are limited and are not a comprehensive
production security or privacy system.

## Design Decisions

### Topic classification instead of unrestricted generation

The model returns a structured topic, which is mapped to
an approved response derived from the knowledge base.

This was chosen to improve factual consistency and
reduce hallucination risk for a home care assistant.

### No vector database

The supplied knowledge base is small enough to include
directly in the classification instructions.

A vector database, embeddings pipeline or additional RAG
infrastructure would add unnecessary complexity.

### Multiple AI providers

Provider adapters keep business logic independent of a
specific external AI service.

Gemini was used for live testing. OpenAI remains an
optional provider, with automatic fallback disabled by
default.

### Minimal frontend

FastAPI serves a responsive HTML, CSS and JavaScript
interface without requiring a separate frontend build
process.

### Phone-based CRM matching

The assessment requires name, phone and preferred
callback time, rather than an email address.

Phone matching was therefore used for the callback
workflow, with multiple matches rejected.

## Assumptions

- Bloom Home Services is a fictional business.
- The supplied knowledge base is the authoritative
  source of business information.
- Callback phone numbers use Australian formats.
- HubSpot live testing uses a dedicated developer
  test account.
- The custom callback property is configured before
  live submissions.
- The application is intended for local assessment
  demonstrations rather than public production traffic.

## Known Limitations

- OpenAI live API calls were not tested because separate
  credentials and billing were not configured.
- Safety and privacy detection use heuristics and may
  produce false positives or miss uncommon patterns.
- The interface displays conversation history, but
  classification does not use persistent multi-turn
  conversational context.
- Inline callback extraction supports common formats,
  including the supplied assessment question.
- Phone-based matching is not an atomic unique-key
  upsert. Concurrent requests or CRM indexing delays
  can still produce duplicate contacts.
- The health endpoint reports application liveness,
  not external provider readiness.
- External API availability, quotas and model lifecycle
  remain outside the application's control.
- Production deployment would require stronger privacy
  controls, abuse protection, rate limiting, HTTPS,
  monitoring and operational policies.
