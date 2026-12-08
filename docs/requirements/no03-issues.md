# No03 CRM Issue Register

This register records problems that should be resolved before implementation. Severity is based on the risk of building incompatible data or security behavior.

## 1. Blocking issues

| ID | Problem | Evidence | Impact | Recommended resolution |
|---|---|---|---|---|
| I-01 | The data model is descriptive only; executable DDL, foreign keys, indexes and delete behavior are missing. | `No3...md:54-138`; the repository has no CRM schema/seed file. | Different members can implement incompatible constraints, and deletes/report queries can fail or leak data. | Approve one SQL schema and seed file before feature work. Define FK actions and indexes explicitly. |
| I-02 | `orders.payment_status` also represents `Đã hủy`, which mixes payment state with order lifecycle. | `No3...md:101-118`, `1369-1384`. | Payment filters, revenue, receivables and cancellation behavior become ambiguous. | Prefer separate `order_status` and `payment_status`; if the four-state field is kept, document the exact state machine and forbid contradictory values. |
| I-03 | The conversion-rate denominator is not well-defined. | The definition says “converted leads / new customers”, while the report repeats `converted_at in period / customers created in period`. | A report can show a misleading percentage and division by zero is unspecified. | Define numerator, denominator, period alignment and zero behavior. Recommended: converted leads in period / leads created in the same period. |
| I-04 | Referential delete behavior is incomplete. | Customer deletion blocks existing orders but deletes activities; admin deletion blocks only existing customers; no FK rules are defined. | Orphan activities/orders or impossible user deletion can occur. | Decide retention policy and enforce it with FKs plus transaction-level checks. |
| I-05 | API paths and response shapes do not match the starter API structure. | Spec names `report.php`, `customer_activity.php`, `customer_csv.php`, `activate.php`; starter uses `app/controller/*.php` and wraps responses with `code`, `data` and `errors`. | Frontend and backend members can implement incompatible endpoints. | Publish one endpoint map, HTTP method list, auth rules and canonical JSON envelope before coding. |

## 2. High-priority issues

| ID | Problem | Evidence | Impact | Recommended resolution |
|---|---|---|---|---|
| I-06 | `converted_at` semantics vary between direct customer creation, manual edit, import and order conversion. | `No3...md:25-26`, `142-154`, `775-781`, `1023`, `1226`. | Conversion reports can count initial customer records as conversions or count the same customer more than once conceptually. | Treat `converted_at` as the first Lead-to-Customer transition only, and define behavior for direct customer/import records. |
| I-07 | The order update table contains a create-only instruction. | `No3...md:1324`: update rules say `order_code` is “Thêm mới: tự sinh”. | An implementation may regenerate order codes during edit and break links/history. | Mark `order_code` immutable in update requirements and add a test that editing an order preserves it. |
| I-08 | CSV import/export has an incomplete canonical contract. | Export uses `type` and `facebook`; import uses the same names, while DB uses `customer_type` and `facebook_url`; update conflict behavior is not fully defined. | Files may not round-trip reliably and imports can overwrite classification/conversion fields incorrectly. | Freeze a versioned header, encoding, delimiter, escaping, null rules, conflict key precedence and updateable columns. |
| I-09 | Session-authenticated endpoints have no explicit CSRF policy. | The starter enables credentialed CORS and accepts `X-CSRF-Token`, but No03 does not define token issuance/validation. | A browser session can be abused by cross-site requests for destructive actions. | Add CSRF requirements for every state-changing endpoint, or use a documented same-origin/token architecture. |
| I-10 | Avatar and CSV upload security rules are incomplete. | Profile/avatar and CSV are in scope, but storage names, MIME sniffing, image limits, executable-file blocking and cleanup rules are not fully specified. | Malicious uploads can expose or execute files, and temporary imports can leak data. | Define server-side MIME/content validation, size limits, generated filenames, non-executable storage and cleanup. |
| I-11 | Mail delivery and transaction failure behavior is underspecified. | Activation/reset flows send email during or immediately around database transactions; no SMTP/provider or `.env` contract is defined. | A mail failure can leave an unusable account or hold a DB transaction open. | Define mail configuration, retry/outbox strategy and the exact state after delivery failure. |
| I-12 | The source uses a weak legacy admin password definition. | `admins.password` is `varchar(64)` and the text says admins retain the old mechanism, while users use `password_hash()`. | Admin credentials may be stored with an incompatible or unsafe hash scheme. | Use `password_hash()`/`password_verify()` for admins too, widen the column (for example `varchar(255)`), and provide a migration/seed rule. |

## 3. Medium-priority issues

| ID | Problem | Evidence | Impact | Recommended resolution |
|---|---|---|---|---|
| I-13 | Timezone and date-boundary rules are not centralized. | Reports use `datetime`, date filters use local-day boundaries, and API starter sets `Asia/Ho_Chi_Minh`. | Records near midnight can appear in the wrong day/month or produce inconsistent reminders. | Document one storage/display timezone and test boundaries for `created`, `activity_at`, `next_contact_at` and `order_date`. |
| I-14 | Receivables can become inconsistent with payment state. | `paid_amount` is derived from status rules, but no database check prevents a fully paid order with a lower amount or a cancelled order with a payment. | KPI totals can disagree across screens. | Define a normalized payment invariant and enforce it during create/update and report queries. |
| I-15 | Login, reset-request and activation abuse controls are not specified. | Login and email reset are public operations; no rate limit, lockout or cooldown is defined. | Brute-force and email-spam risk remains unbounded. | Add rate limits/cooldowns and audit logging appropriate for the assignment environment. |
| I-16 | Report empty-state and zero-denominator behavior is incomplete. | Empty charts are specified, but conversion percentage and KPI comparison when the baseline is zero are not fully defined. | UI can render `NaN`, infinity or inconsistent dashes. | Specify `0`, `—` or “not available” for every zero-denominator KPI and test an empty database. |
| I-17 | The source file has a misleading `## folder` heading and hard-coded paths that do not exist in the current starter tree. | `No3...md:6`, paths such as `web/import_template.csv` and `final-api/batch/...`; current tree only contains `final-api/app/...`. | Developers may place files in different roots and the deployment instructions will not work. | Replace with an explicit project layout and resolve the frontend/API/batch roots before implementation. |

## 4. Additional findings confirmed by review

| ID | Finding | Verdict | Required action |
|---|---|---|---|
| I-18 | Conversion rate can exceed 100%. | Confirmed. `converted_at` counts old leads converted in the period, while the denominator counts only customers created in the period. Direct customer creation/import also sets `converted_at`. | Define the denominator and the zero case; do not label the metric final until this is decided. |
| I-19 | “Customer” has two incompatible meanings. | Confirmed. The concept says a customer has purchased, but forms allow type `customer` directly and allow manual Lead/Customer changes. Reverting a customer with orders to Lead is unspecified. | Decide whether type is manual classification or derived from orders, and define the reverse-transition rule. |
| I-20 | CSV export cannot round-trip through import as specified. | Confirmed. Export has 11 columns while import requires the exact 7-column template. Export also prefixes formula-looking values with `'`, but import has no unescape rule. | Use separate export/import schemas or define a versioned round-trip format and safe-value restoration rule. |
| I-21 | CSV conflict precedence is unspecified. | Confirmed. A row can match customer A by code and customer B by email/phone. | Define conflict-key priority and reject ambiguous rows by default. |
| I-22 | Customer edit rules contain copy-paste contradictions. | Confirmed. Code is described as required on edit but also auto-generated when empty; UPDATE lists `user_id`; duplicate checks do not state self-exclusion. | Keep `user_id` server-owned, require an existing code on edit, exclude the current ID from uniqueness checks and never update ownership. |
| I-23 | Order edit rules contain a copy-paste error. | Confirmed. The UPDATE table says to generate `order_code` as if creating a new order. | Make `order_code` immutable after INSERT and test that edit preserves it. |
| I-24 | `MAX + 1` code generation is race-prone. | Confirmed. A transaction alone does not prevent two requests from selecting the same maximum. | Keep composite UNIQUE keys and retry code generation after a duplicate-key failure. Apply the same database-backed uniqueness principle to email and phone. |
| I-25 | Report revenue/paid history is order-date based and mutable. | Confirmed. There is no payment table; “paid in month X” means payment recorded on orders placed in month X, and deleting/editing source rows changes old reports. | Document this accounting meaning in the final report and decide whether historical snapshots are out of scope. |
| I-26 | The PHP-page specification is not directly the Vue/API contract. | Confirmed. It names redirects and page endpoints such as `customer_csv.php` and `activate.php`, while the starter accepts JSON through controllers and requires a separate multipart endpoint for uploads. | Define API routes, JSON envelope, `session_start()`, `credentials: 'include'`, multipart temporary-file flow, Vue activation route/redirect and CSRF policy. |
| I-27 | Registration confirmation displays the password as plain text. | Confirmed. The confirmation table says to display both password fields as read-only values. | Never render the password or confirmation value; show only a masked/omitted indicator. |
| I-28 | The “5 requests in 10 minutes” control is session-only. | Confirmed, with scope correction: it applies to forgot-password requests, not login attempts. | Rate-limit by a server-side key such as IP plus normalized email, with a response that does not reveal account existence. |
| I-29 | Admin password storage is left as a legacy exception. | Confirmed. Users use `password_hash()`, but admins use an unspecified old mechanism and `varchar(64)`. | Use the same password hashing policy for admins and migrate the column before implementation. |
| I-30 | Mandatory vs advanced UI behavior is inconsistent between documents. | Confirmed. The detailed specification describes popups and Chart.js, while `assigne_list.md` marks popup/Chart.js and CSV work as advanced. | Use `assigne_list.md` for delivery priority: complete mandatory table/KPI flows first; leave Chart.js, popup and CSV enhancements as NC. |

## 5. Implementation readiness

The starter code currently provides only database connection, JSON/CORS helpers, common validation/pagination and an announcement example. It does not yet provide authentication, session authorization, mail, routing, CRM models, SQL schema, Vue screens or tests. Therefore the first implementation milestone must deliver shared foundations and a tested schema before the No03 screens are built.

## 6. Decision checklist

- [ ] Approve the order status/payment status model.
- [ ] Approve the conversion-rate formula and `converted_at` lifecycle.
- [ ] Approve DDL, FK actions, indexes and user/customer delete policy.
- [ ] Approve endpoint paths and JSON response envelope.
- [ ] Approve CSRF, upload, mail and rate-limit rules.
- [ ] Approve timezone and report zero-value behavior.
