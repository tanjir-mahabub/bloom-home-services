# Bloom Intake — Verification Report

## Environment

- Development environment: LocalWP on Windows
- PHP version: 8.2.29
- Site URL: http://bloom-home-services.local
- Database schema version: 1.1.0
- Test date: 2 December 2026
- Test data: Fictional enquiry records

## Security and Database Tests

| ID     | Test                                                                   | Result               |
| ------ | ---------------------------------------------------------------------- | -------------------- |
| SEC-01 | Plugin PHP syntax validation                                           | PASS                 |
| SEC-02 | CSV formula-like value encoding                                        | PASS                 |
| SEC-03 | Normal CSV text preservation                                           | PASS                 |
| SEC-04 | International phone CSV encoding                                       | PASS                 |
| SEC-05 | Reusable test fixture execution                                        | PASS                 |
| SEC-06 | Administrator page authorization                                       | Pending confirmation |
| SEC-07 | Subscriber authorization                                               | Pending confirmation |
| SEC-08 | Unauthenticated export rejection                                       | Pending confirmation |
| SEC-09 | Export nonce verification                                              | Pending confirmation |
| SEC-10 | Stored HTML output escaping                                            | Pending confirmation |
| SEC-11 | Admin search regression tests                                          | Pending confirmation |
| DB-01  | WordPress database connectivity                                        | PASS                 |
| DB-02  | Enquiry table existence                                                | PASS                 |
| DB-03  | Database schema version 1.1.0                                          | PASS                 |
| DB-04  | Phone column changed to VARCHAR(32)                                    | PASS                 |
| DB-05  | Four existing records available                                        | PASS                 |
| DB-06  | Recorded snapshots contain identical data                              | PASS                 |
| DB-07  | Leading zero preservation                                              | PASS                 |
| DB-08  | International phone number preservation                                | PASS                 |
| DB-09  | No recorded queries during an up-to-date migration check               | PASS                 |
| DB-10  | Test fixture execution after schema update                             | PASS                 |
| DB-11  | Fresh installation schema creation                                     | Not tested           |
| DB-12  | Original INT-to-VARCHAR migration from a confirmed pre-migration state | Not fully verified   |

## Observed Results

- Schema version: 1.1.0
- Phone column: VARCHAR(32)
- Existing enquiry count: 4
- Snapshot comparison: FC reported no differences encountered.
- Local phone test: 0491570159
- International phone test: +61491570159

## Environment Issues

- Bash-style PHP variable escaping caused WP-CLI execution errors in Windows CMD. Corrected commands and PHP fixtures were used successfully.
- The MySQL CLI returned authentication error 1045. WordPress database operations through wpdb remained functional, so verification continued through WP-CLI eval.

## Limitations

- The first recorded schema inspection already showed VARCHAR(32). Therefore, the identical snapshots do not independently establish preservation across the original INT-to-VARCHAR migration.
- Previously lost phone digits cannot be reconstructed reliably without an authoritative source.
- Browser-based authorization, nonce, and rendering tests must be confirmed separately.
- Public form submission security and the remaining functional requirements are still under development.
