# Theme Verification Evidence

## Overview

This directory contains verification evidence for
Part 4 of the Bloom Home Services assessment.

The Get Started page was evaluated for responsive
layout, performance, accessibility, SEO, structured
data and integration with the Bloom Intake plugin.

## Test Environment

- Date: 2 December 2026
- Environment: LocalWP
- Browser: Google Chrome
- Lighthouse version: 13.5.0
- Audit mode: Navigation
- Devices: Desktop and Mobile
- URL: http://bloom-home-services.local/

## Evidence Files

| File                    | Description                                         |
| ----------------------- | --------------------------------------------------- |
| mobile.jpg              | Full-page mobile screenshot of the Get Started page |
| lighthouse-desktop.html | Detailed desktop Lighthouse audit                   |
| lighthouse-mobile.html  | Detailed mobile Lighthouse audit                    |
| lighthouse-desktop.jpg  | Desktop Lighthouse score screenshot                 |
| lighthouse-mobile.jpg   | Mobile Lighthouse score screenshot                  |

The HTML reports contain detailed audit results,
performance metrics and diagnostic information.

The JPG screenshots provide a quick visual reference
for the Lighthouse scores.

## DOM Verification

The following checks were performed using the browser
developer console.

| Verification                              | Result |
| ----------------------------------------- | ------ |
| Exactly one H1                            | PASS   |
| Exactly one Bloom Intake form             | PASS   |
| Five FAQ items                            | PASS   |
| Callback anchor exists                    | PASS   |
| Meta description exists                   | PASS   |
| JSON-LD structured data exists            | PASS   |
| No horizontal overflow in tested viewport | PASS   |

All seven DOM verification checks passed.

## Implementation Highlights

- Lightweight custom WordPress theme.
- Mobile-first responsive layout.
- Native Gutenberg content management.
- Existing Bloom Intake shortcode integration.
- Editable business information through the Customizer.
- Editable hero content, FAQs and meta description.
- Featured Image support.
- Optimized local SVG hero illustration.
- Semantic heading structure.
- Visible click-to-call telephone links.
- Shared FAQ data source for visible content and JSON-LD.
- No external page builder dependency.

## Lighthouse Verification

Desktop and mobile Lighthouse reports are included
in this directory.

An earlier desktop audit encountered a NO_FCP error.
A subsequent desktop audit completed successfully.

The initial mobile audit reported browser extension
interference. A subsequent clean-browser audit was
performed to reduce environmental interference.

Refer to the included HTML reports for the final
measured scores and detailed performance metrics.

## Observations and Limitations

The website runs in a local development environment.

HTTP-related Best Practices findings should be
addressed through HTTPS configuration before any
production deployment.

Lighthouse results are laboratory measurements and
may vary depending on browser configuration, device
emulation, CPU load and network conditions.

Automated accessibility checks do not establish
complete WCAG compliance.

SEO scores and structured data do not guarantee
search rankings or AI-generated citations.

The supplied knowledge base does not contain a
verified office street address. No address has
been invented.

Bloom Home Services is a fictional assessment
business. No production deployment or public
indexing has been performed.
