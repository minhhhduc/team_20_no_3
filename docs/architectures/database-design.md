# Database Design

## Scope

Source: the DB section of `cuoi ky/No3_quan_ly_khach_hang_crm.md`.

Keep all five tables and every field from the assignment. This design adds relationships, keys and indexes and specifies data types. It does not add fields, split payment states, introduce a payment table or change business rules.

## Data types

Use InnoDB and `utf8mb4`. All primary and foreign IDs use `INT UNSIGNED` so referenced and referencing columns match. Every `id` is an `AUTO_INCREMENT` primary key.

Use `TINYINT UNSIGNED` for the assignment's small status/type flags. Use `INT UNSIGNED` for quantity. The widths in `int(10)`, `int(6)` and `int(1)` are not digit-count validation; retain the assignment's input limits in application validation.

Keep the assignment's string lengths, decimal precision and date/datetime fields. Monetary values use `DECIMAL`, not floating point.

### admins — A / Đức

| Field | Data type | Key / relationship |
|---|---|---|
| id | INT UNSIGNED | Primary key, AUTO_INCREMENT |
| login_id | VARCHAR(20) | Unique key |
| password | VARCHAR(64) | — |
| actived_flag | TINYINT UNSIGNED | — |
| reset_password_token | VARCHAR(100) | — |
| updated | DATETIME | — |
| created | DATETIME | — |

The admin table stays separate from users. Its password field remains `VARCHAR(64)` as specified; this schema does not infer or change the existing admin password mechanism.

### users — A / Đức

| Field | Data type | Key / relationship |
|---|---|---|
| id | INT UNSIGNED | Primary key, AUTO_INCREMENT |
| email | VARCHAR(100) | Unique key |
| password | VARCHAR(255) | — |
| name | VARCHAR(50) | — |
| avatar | VARCHAR(250) | — |
| status | TINYINT UNSIGNED | Index prefix with created |
| activation_token | VARCHAR(64) | Non-unique index |
| token_expired | DATETIME | — |
| last_login | DATETIME | — |
| reset_requested | TINYINT UNSIGNED | Index prefix with created |
| reset_requested_at | DATETIME | — |
| updated | DATETIME | — |
| created | DATETIME | Index |

`activation_token` is indexed without UNIQUE: the assignment clears it to an empty string after activation, so several activated users can have the same empty value.

### customers — B / Giáp

| Field | Data type | Key / relationship |
|---|---|---|
| id | INT UNSIGNED | Primary key, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Foreign key to users.id; composite key prefix |
| code | VARCHAR(20) | Unique with user_id |
| name | VARCHAR(100) | — |
| customer_type | TINYINT UNSIGNED | Index with user_id |
| email | VARCHAR(100) | Nullable; unique with user_id |
| phone | VARCHAR(11) | Nullable; unique with user_id |
| facebook_url | VARCHAR(255) | — |
| note | TEXT | — |
| next_contact_at | DATETIME | Index with user_id |
| converted_at | DATETIME | Index with user_id |
| updated | DATETIME | — |
| created | DATETIME | Index with user_id |

Store absent customer email/phone as NULL as specified. This allows multiple customers without that value while enforcing uniqueness for supplied values within one user. Phone numbers stay strings to retain the leading zero.

### customer_activities — C / Hiếu

| Field | Data type | Key / relationship |
|---|---|---|
| id | INT UNSIGNED | Primary key, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Foreign key to users.id; composite foreign key prefix |
| customer_id | INT UNSIGNED | Composite foreign key to customers |
| activity_type | TINYINT UNSIGNED | — |
| activity_at | DATETIME | Index with user_id, customer_id and id |
| content | VARCHAR(1000) | — |
| next_contact_at | DATETIME | — |
| created | DATETIME | — |

### orders — C / Hiếu

| Field | Data type | Key / relationship |
|---|---|---|
| id | INT UNSIGNED | Primary key, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Foreign key to users.id; composite key prefix |
| customer_id | INT UNSIGNED | Composite foreign key to customers |
| order_code | VARCHAR(20) | Unique with user_id |
| order_date | DATE | Index with user_id and id |
| product_name | VARCHAR(200) | — |
| quantity | INT UNSIGNED | — |
| unit_price | DECIMAL(12,0) | — |
| total_amount | DECIMAL(15,0) | — |
| payment_status | TINYINT UNSIGNED | Index with user_id and order_date |
| paid_amount | DECIMAL(15,0) | — |
| note | TEXT | — |
| updated | DATETIME | — |
| created | DATETIME | — |

`payment_status` keeps all four assignment values, including cancellation. Totals and payment validation remain application responsibilities as specified.

## Relationships

```mermaid
erDiagram
    users ||--o{ customers : owns
    users ||--o{ customer_activities : owns
    users ||--o{ orders : owns
    customers ||--o{ customer_activities : has
    customers ||--o{ orders : has
```

`admins` is independent and has no foreign-key relationship to CRM business records.

### Foreign keys

| Table | Columns | Reference | ON DELETE | ON UPDATE |
|---|---|---|---|---|
| customers | user_id | users(id) | RESTRICT | RESTRICT |
| customer_activities | user_id | users(id) | RESTRICT | RESTRICT |
| customer_activities | user_id, customer_id | customers(user_id, id) | CASCADE | RESTRICT |
| orders | user_id | users(id) | RESTRICT | RESTRICT |
| orders | user_id, customer_id | customers(user_id, id) | RESTRICT | RESTRICT |

The composite foreign keys prevent pairing a customer's ID with a different user's ID. A simple `customer_id -> customers.id` foreign key alone cannot enforce that relationship.

RESTRICT on user deletion preserves the assignment rule that users with customers cannot be deleted. Orders block customer deletion, including cancelled orders. Activities cascade when an eligible customer is deleted, matching the assignment's activity cleanup rule. IDs and ownership remain stable.

## Unique keys

| Table | Key name | Columns | Purpose |
|---|---|---|---|
| admins | uq_admins_login_id | login_id | Unique admin login |
| users | uq_users_email | email | Unique user login email |
| customers | uq_customers_user_code | user_id, code | Customer code unique within one user |
| customers | uq_customers_user_email | user_id, email | Supplied email unique within one user |
| customers | uq_customers_user_phone | user_id, phone | Supplied phone unique within one user |
| customers | uq_customers_user_id | user_id, id | Referenced key for composite customer foreign keys |
| orders | uq_orders_user_code | user_id, order_code | Order code unique within one user |

The composite customer ID key supports the relationship constraint; `id` remains the table's primary key. These keys do not add any fields.

## Non-unique indexes

| Table | Index name | Columns | Supports |
|---|---|---|---|
| users | idx_users_created | created, id | Admin user list |
| users | idx_users_status_created | status, created, id | Status filter and inactive-user batch |
| users | idx_users_reset_created | reset_requested, created, id | Pending reset filter |
| users | idx_users_activation_token | activation_token | Activation lookup |
| customers | idx_customers_user_type | user_id, customer_type | Customer classification filter |
| customers | idx_customers_user_created | user_id, created | Creation filter and monthly customer report |
| customers | idx_customers_user_next_contact | user_id, next_contact_at | Follow-up reminders |
| customers | idx_customers_user_converted | user_id, converted_at | Monthly conversion report |
| customer_activities | idx_activities_user_customer_time | user_id, customer_id, activity_at, id | Composite FK, customer history and latest activity |
| orders | idx_orders_user_customer_date | user_id, customer_id, order_date, id | Composite FK and customer order list |
| orders | idx_orders_user_date | user_id, order_date, id | Order list and monthly reports |
| orders | idx_orders_user_status_date | user_id, payment_status, order_date | Payment filter and unpaid-order reminders |

Composite indexes beginning with `user_id` also support the corresponding single-column user foreign keys; do not add duplicate user_id-only indexes without a separate need. Substring searches such as `LIKE '%keyword%'` are not promised to become indexed searches by this design.

## Implementation status

This document specifies the database design. It does not execute CREATE TABLE statements, create a live database or add schema/seed SQL files. All original fields are preserved: admins (7), users (13), customers (13), customer_activities (8), orders (14).
