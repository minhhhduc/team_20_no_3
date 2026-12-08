# CRM Architecture Overview

## 1. Status and scope

- **Status:** target architecture for the No03 CRM implementation.
- **Source:** `cuoi ky/No3_quan_ly_khach_hang_crm.md`.
- **UI reference:** The assignment HTML is illustrative only. Its layout, styling, navigation and message wording are not mandatory implementation requirements.
- **Current code baseline:** `cuoi ky/final-api` contains shared PHP API helpers and an announcement example only. Authentication, CRM controllers/models, schema, Vue source and batch code are not implemented yet.

## 2. Target system boundary

```text
Vue frontend
    │ JSON requests / multipart uploads
    │ session credentials + CSRF token when enabled
    ▼
PHP API controllers
    │ authorization, validation, transactions
    ▼
PHP models ─── MySQL database
    │
    ├── Mail adapter for activation/reset messages
    └── PHP CLI batch for inactive-user cleanup
```

The browser must not connect directly to MySQL. The API is the only boundary allowed to read or mutate CRM data.

## 3. Layers and responsibilities

### 3.1 Vue frontend

- Implements the CRM business functions and authorization rules. The team may adapt screen organization and presentation independently of the HTML demo.
- Calls JSON endpoints through one shared API client.
- Uses `credentials: 'include'` for session cookies when frontend and API run on different local origins.
- Uses `multipart/form-data` only for avatar/CSV upload endpoints; JSON endpoints continue to use `application/json`.
- Does not send an authoritative `user_id`; the server derives ownership from the session.
- Keeps UI validation for feedback but treats server validation as authoritative.

### 3.2 PHP API

- Initializes error handling, CORS and response headers through the existing shared API helper.
- Starts the session before reading or writing session state.
- Authorizes the actor and rechecks the user status for every user request.
- Validates request input at the boundary and uses prepared statements.
- Returns the shared response envelope:

```json
{
  "success": true,
  "code": 200,
  "message": "...",
  "data": {},
  "errors": {}
}
```

- Treats another user's resource as not found after applying `user_id = :uid` ownership conditions.

### 3.3 Models and database

- Models receive validated values and the authenticated owner ID from the controller/service layer.
- Models do not read `$_GET`, `$_POST`, session state or output JSON.
- Customer, activity and order writes that change more than one table use one database transaction.
- The database enforces ownership-related uniqueness and foreign-key behavior defined in `docs/requirements/data-model.md`.
- The complete field types, relationships, keys and indexes are defined in [Database Design](database-design.md). All assignment fields are retained.

### 3.4 Mail adapter

- A shared mail adapter handles activation and admin-processed password reset messages.
- SMTP/provider settings come from environment configuration, never source code.
- Mail failure behavior must be decided before implementing registration/reset transactions.

### 3.5 CLI batch

- `delete_inactive_users.php` is invoked by PHP CLI only.
- It shares the database connection/configuration but has no browser/session dependency.
- It logs success/failure and applies the final user deletion policy.

## 4. Authentication and data isolation

Two session roles are kept separate:

- `$_SESSION['user']` for regular users.
- `$_SESSION['admin']` for administrators.

The server must reject cross-role access. For every customer, activity and order query:

1. Read the authenticated user ID from the server-side session.
2. Add the ownership predicate to the query.
3. Verify related records belong to the same owner inside the same transaction when writing.
4. Do not echo a different error for “not found” versus “belongs to another user”.

## 5. Endpoint organization

The source specification uses legacy page-like names such as `report.php`, `customer_activity.php` and `activate.php`. The starter uses controller files under `app/controller`. Before implementation, choose one convention:

- **Recommended:** keep controllers under `app/controller`, expose stable API routes, and let Vue own navigation.
- Keep endpoint names and methods in one endpoint map; do not infer them separately in each member's screen.
- Use the existing JSON envelope for every JSON endpoint.
- Use separate multipart endpoints for avatar and CSV uploads.

The exact route map is intentionally not invented here because those endpoints do not exist in the current starter.

## 6. Core write flows

### Customer create/update

Validate normalized contact values, resolve the owner from the session, enforce user-scoped uniqueness and update `converted_at` according to the assignment rules.

### Activity create/delete

Insert/delete the activity and recalculate `customers.next_contact_at` atomically. The client never supplies `user_id` as an ownership authority.

### Order create/update

Validate the customer belongs to the current user, calculate `total_amount` on the server, preserve `order_code` on update and update lead conversion in the same transaction.

### CSV import

Upload and preview without database writes, show row-level errors, then write all accepted rows in one transaction. The CSV contract must be shared with export before implementation.

## 7. Team ownership

| Boundary | Owner | Integration responsibility |
|---|---|---|
| Authentication, session, authorization, mail and batch | A | Publishes auth helper and session contract. |
| Customer schema, seed, customer CRUD and CSV | B | Publishes customer fields and ownership constraints. |
| Activities, orders, reports and reminders | C | Publishes order/report data contracts and consumes customer contract. |
| Shared response envelope and frontend API client | Whole team | Agree once; all members use the same contract. |

## 8. UI decision for the current milestone

The assignment HTML is a visual reference, not a fixed UI contract. The team may change layout, colors, component choices, navigation and message wording. Preserve the required business functions, input validation and data isolation. Page documents describe functional responsibilities; they do not require copying the demo pixel for pixel.

## 9. Decisions required before implementation

- Keep the assignment's payment states, conversion fields and formulas; the database design does not change business rules.
- [ ] Finalize API routes, multipart upload flow and Vue/API navigation boundary.
- [ ] Decide CSRF handling for credentialed session requests.
- Database types, keys, indexes and foreign-key actions are specified in [Database Design](database-design.md); executable DDL is a later implementation task.
- [ ] Finalize mail failure handling and environment configuration.
