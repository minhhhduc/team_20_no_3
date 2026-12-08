# CRM Requirements

## 1. Document status

- **Source specification:** `cuoi ky/No3_quan_ly_khach_hang_crm.md`.
- **Scope:** CRM for individual users in a shared SaaS-style system.
- **Current implementation baseline:** the repository contains only the starter PHP API (`final-api/app/common`, `final-api/app/controller`, and `final-api/app/model`). CRM authentication, schema, frontend and business endpoints are not implemented yet.
- **Related team assignment:** `docs/team-assignment.md`.

This document is the implementation summary. The source specification remains the detailed UI and validation reference.

## 1.1 UI scope for this milestone

- The HTML demo in `cuoi ky/No3_quan_ly_khach_hang_crm.html` is a visual reference only; its layout, styling and message wording are not mandatory.
- This documentation milestone does not implement or redesign Vue screens.
- Vue screens must preserve CRM business rules, validation and authorization while calling the agreed JSON API. The team may adapt screen layout and navigation.
- Any UI behavior that conflicts with the team assignment uses the assignment priority: mandatory work first; Chart.js, popup and CSV enhancements remain advanced work unless the team explicitly promotes them.

## 2. Product goal

Allow a registered user to manage their own leads and customers, record follow-up activities, create and track orders, import/export customer data, and view reports. One user must never read or modify another user's business data.

## 3. Actors and access rules

| Actor | Access |
|---|---|
| Admin | Login with the `admins` table; manage user status, delete eligible users and process password reset requests. Admin cannot view customer, activity or order data. |
| User | Register, activate by email, manage their profile, customers, activities, orders, CSV operations and reports. |
| Cron process | Delete users that remain inactive beyond the configured retention period. No browser access. |

Every user business query must derive `user_id` from the authenticated server-side session. Never trust `user_id` from a URL, form, JSON body or hidden input. A resource from another user must behave as not found, not as an authorization-revealing response.

## 4. Functional scope

| Area | Screens / process | Owner |
|---|---|---|
| Authentication | Login, two home pages, registration, email activation, profile, change password, password-reset request, admin user management, inactive-user cron | A |
| Customers | Customer search, create, edit, detail, activity history, CSV import/export | B, with C for activity history |
| Orders | Order search, create, edit, delete, customer conversion in a transaction | C |
| Reports | KPI cards, monthly series, top five customers, Chart.js rendering | C |
| Shared foundations | Database seed, API response format, authorization helper, mail helper and frontend API client | Whole team; agree ownership before implementation |

### 4.1 Detailed ownership by screen

| Requirement area | Primary owner | Concrete deliverables | Dependency / collaboration |
|---|---|---|---|
| No1 — Login and Home | A | Login, logout, session setup, role separation, `auth.php`, admin home, user home shell and authorization checks | C supplies the user-home reminder data contract; all members use A's authorization helper. |
| No2 — Admin user management | A | User search, lock/unlock, delete validation, reset request processing and reset email | Uses A's `mail.php`; deletion rules must follow the shared data model. |
| No3 — User registration | A | Registration validation, password hashing, activation token creation, activation email and user seed flow | Depends on the agreed `users` schema and mail configuration. |
| No4 — Email activation | A | Token validation, expiry, single-use activation and activation result states | Must be compatible with the batch retention rule. |
| No5 — User profile | A | Profile display/update, avatar handling and password change | Avatar security rules are shared implementation requirements. |
| Batch — Delete inactive users | A | CLI-only `delete_inactive_users.php`, transaction, avatar cleanup and batch log | Must use the final `users` FK/delete policy. |
| Customer schema and seed | B | `customers` schema, customer seed data and customer-scoped uniqueness | C depends on customer IDs for activities and orders; A supplies authenticated user IDs. |
| No6 — Customer search | B | Filters, pagination, order count, revenue, reminders column, delete/edit/detail actions and Export CSV | C supplies order aggregation and reminder data rules. |
| No7 — Customer create | B | Create flow, validation, code generation, contact normalization and conversion fields | Must use the shared transaction and uniqueness rules. |
| No8 — Customer edit | B | Edit flow, ownership checks, duplicate checks and conversion-field updates | C must be notified of the final customer conversion semantics. |
| No9 — Customer detail base | B | Customer information, KPI cards, order table and navigation to create/edit order | C owns the activity section embedded in this page. |
| No9 — Care history | C | Activity list, add-activity popup, delete activity and `next_contact_at` recalculation | Depends on B's customer-detail page and shared activity API contract. |
| No10 — Customer Import CSV | B | Template, upload/preview, row validation, duplicate handling, transactional import and error report | Must use the same validation rules as No7 and the final CSV contract. |
| No11 — Order search | C | Filters, pagination, customer join, totals across all results and delete action | Depends on B's customer schema and the final order/payment state model. |
| No12 — Order create | C | Create flow, server-side total calculation and lead-to-customer conversion transaction | Requires B's customer data and A's authorization helper. |
| No13 — Order edit | C | Edit flow, immutable order code, status/payment validation, ownership checks and conversion updates | Must follow the final order state machine and transaction rules. |
| No14 — Reports | C | KPI API, monthly zero-filled series, top five customers and Chart.js rendering | Depends on final definitions for conversion, revenue, payment and receivables. |
| User-home reminders | C | Customer follow-up reminders and unpaid-order reminders shown in the user home | Integrated into A's user-home shell; data remains scoped by `user_id`. |

### 4.2 Shared work and review

| Shared item | Responsible coordination | Required contributors |
|---|---|---|
| SQL schema and seed baseline | B coordinates customer tables | A defines `admins/users`; C defines activity/order/report seed cases. |
| `auth.php` and server authorization | A | B and C review for IDOR and role isolation. |
| `mail.php` and mail configuration | A | B/C provide activation, reset and business-message requirements. |
| API response and frontend API client | Whole team, agree before feature work | All endpoint owners must use the same JSON envelope and error format. |
| Cross-review | A reviews C, B reviews A, C reviews B | Each reviewer tests ownership boundaries and invalid IDs, not only the happy path. |

## 5. Required screens and outcomes

### 5.1 Authentication and administration

- User login accepts email; admin login accepts `login_id`.
- Inactive or locked users cannot log in.
- Registration creates an inactive user, sends a 24-hour activation link and does not expose whether an email already exists.
- Profile supports viewing account information, avatar update and password change.
- Admin can search users, lock/unlock, delete only users allowed by the data-retention rule, and process a password-reset request.
- A locked user is rejected on every subsequent request after the server rechecks status.

### 5.2 Customers and activities

- Search supports keyword, customer type, creation date range and follow-up-needed filter.
- Search results include order count and revenue calculated from non-cancelled orders.
- Create/edit validates contact data and requires at least one of email, phone or Facebook URL.
- Customer detail shows customer information, KPI cards, all activities and related orders.
- Adding an activity inserts the activity and updates the cached next-contact date atomically.
- Deleting an activity recalculates the cached next-contact date when the latest activity is removed.
- Customer deletion is blocked when the customer has any order and must delete activities atomically when allowed.
- CSV import validates every row before writing. A successful import writes all accepted rows in one transaction; any write failure rolls back the whole import.
- CSV export returns all filtered rows, not only the current page, and uses UTF-8 with BOM.

### 5.3 Orders

- Search supports customer, product name, payment status and order-date range.
- Results include totals for all matching rows, not only the current page.
- Server calculates `total_amount`; the client-calculated value is display-only.
- Creating a non-cancelled order for a lead promotes the customer in the same transaction.
- Editing an order must preserve its immutable order code and recalculate derived values on the server.
- An order belonging to another user must not be readable, editable or deletable by changing its ID.

### 5.4 Reports

- User selects a month range of at most 24 months and cannot request future months.
- API returns a complete month array, including zero-value months.
- Report data is scoped to the current user and excludes cancelled orders from revenue and order counts.
- Report includes customer totals, new customers, conversions, revenue, paid amount, order count, receivables and top five customers.
- Frontend destroys old Chart.js instances before rendering a new result.

### 5.5 Batch process

- `batch/delete_inactive_users.php` runs only from PHP CLI.
- It deletes users with `status = 0` older than the retention period and writes a success/error log.
- It must not delete a user that was activated before the delete statement executes.

## 6. Non-goals

- Product catalog, inventory and multi-item orders.
- Admin access to user-owned CRM data.
- A separate company/tenant table in this iteration; the user is the data owner boundary.
- Automatic email sending for a user password-reset request; the source specification assigns final reset processing to an admin.

## 7. Delivery order

1. Agree on schema, constraints, seed data and shared API response format.
2. Implement authentication, session authorization and mail helper.
3. Implement customer schema, search and CRUD.
4. Implement customer detail and activities.
5. Implement orders and lead conversion transaction.
6. Implement import/export and reports.
7. Implement cron, security checks and cross-user acceptance tests.

## 8. Acceptance gates

- A second user cannot see, update or delete the first user's customers, activities or orders by changing any ID or request field.
- Duplicate customer codes, emails and phone numbers are rejected within one user's scope, including concurrent requests.
- A failed email or failed CSV row write cannot leave a partial registration/import state.
- Order totals and report totals are calculated on the server and match the seeded data.
- Admin endpoints cannot be called with a user session, and user endpoints cannot be called with an admin session.
