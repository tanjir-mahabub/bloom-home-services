## Part 2 — AI Assistant

### AI Tools Used

- ChatGPT: architecture planning, implementation guidance,
  debugging assistance, regression test design and
  documentation drafting.

### Human Verification

AI-generated implementation guidance was reviewed and
executed in the local Python environment.

Verification included live Gemini requests, HubSpot
contact creation and updates, browser testing, offline
regression tests and the supplied assessment questions.

### Example of an AI-Assisted Implementation Issue

The initial configuration recommended the
gemini-2.5-flash-lite model.

Live API testing showed that this model was no longer
available to new users. The API returned a 404 response.

The configuration was updated to gemini-3.5-flash-lite
and verified using an independent API request before
testing the complete assistant.

Another issue occurred when the initial welcome message
preserved indentation from the HTML markup. This was
identified through browser screenshots and corrected
through changes to the message markup and CSS.

### Verification Outcome

- Offline regression tests: 20/20 passed.
- Mock assessment tests: 10/10 passed.
- Live CRM assessment tests: 10/10 passed.

All final responses were reviewed against the supplied
assessment expectations.
