# No03 CRM Data Model Requirements

## 1. Tables

| Table | Purpose | Required ownership / relationships |
|---|---|---|
| `admins` | Pre-created administrator accounts | Independent from `users`; no CRM data access |
| `users` | User accounts and activation/status state | One user owns many `customers` and `orders` |
| `customers` | Leads and customers | `user_id` owner; one customer has many activities and orders |
| `customer_activities` | Follow-up history | Must reference both `user_id` and `customer_id` owned by the same user |
| `orders` | One-product/service orders | `user_id` owner; `customer_id` must belong to the same user |

## 2. Required fields and invariants

### `users`

- `id` primary key.
- `email` unique and normalized to lowercase.
- `password` stores a password hash, never plaintext.
- `status`: `0 = inactive`, `1 = active`, `2 = locked`.
- `activation_token` is single-use and expires after 24 hours.
- `reset_requested` and `reset_requested_at` represent an admin-handled reset request.
- `created`, `updated` use one documented application timezone.

### `customers`

- `user_id` is mandatory and is never accepted from the client as an authority value.
- `code` is unique per user. Auto-generated codes use the agreed `KH` format.
- `customer_type`: `1 = lead`, `2 = customer`.
- `email`, `phone` and `facebook_url` are nullable, but at least one contact value is required on create/import.
- `email` and normalized phone are unique within one user.
- `converted_at` records the first defined Lead-to-Customer conversion event, not an arbitrary later edit.
- `next_contact_at` is a cache of the latest activity's next-contact value and must be recalculated after deletion of the latest activity.

### `customer_activities`

- `user_id` and `customer_id` are mandatory.
- `activity_type` has a fixed documented enum mapping.
- `activity_at` cannot be later than `next_contact_at` when a next contact is supplied.
- Reads, inserts and deletes must verify both the customer ID and the current user ID.

### `orders`

- `user_id` and `customer_id` are mandatory.
- `order_code` is unique per user and immutable after creation.
- `quantity`, `unit_price`, `total_amount` and `paid_amount` use server-side numeric validation.
- `total_amount = quantity * unit_price` is calculated on the server.
- `paid_amount` must be consistent with the chosen payment/order state.
- A customer and its order must have the same `user_id`.

## 3. Constraints and indexes to include in the DDL

The source specification describes logical uniqueness but does not provide executable DDL. The schema implementation must explicitly define:

- Primary keys for all tables.
- Foreign keys for `customers.user_id`, `customer_activities.user_id`, `customer_activities.customer_id`, `orders.user_id` and `orders.customer_id`.
- Composite unique keys for `(user_id, code)` and `(user_id, order_code)`.
- User-scoped uniqueness for normalized customer email and phone.
- Indexes supporting `user_id`, customer status/type, `created`, `next_contact_at`, `order_date`, `payment_status` and foreign-key joins.
- Delete behavior for customers, activities, orders and users. Do not rely on the database default.

## 4. Transaction boundaries

| Operation | Atomic work |
|---|---|
| Customer create/update | Validate uniqueness, write customer and set conversion fields together. |
| Activity create | Insert activity and update `customers.next_contact_at`. |
| Activity delete | Delete activity and recalculate the cached next-contact value. |
| Customer delete | Confirm there are no orders, delete activities and delete customer. |
| Order create/update | Validate ownership, calculate totals and update lead conversion in one transaction. |
| CSV import | Validate preview first, then insert/update all accepted rows in one transaction. |
| User registration | Insert user and send activation mail according to the chosen mail-failure strategy. |
| Admin password reset | Prevent competing reset operations and send the new credential according to the chosen mail-failure strategy. |

## 5. Seed data requirements

- At least two active users with isolated customers, activities and orders.
- Leads with no orders and customers with multiple non-cancelled orders.
- Cancelled, partially paid and fully paid orders.
- Activities with past, current-day and future follow-up dates.
- Data spanning at least 12 months so every report series can be checked.
- Duplicate-looking codes, emails and phone numbers across different users to prove that user-scoped uniqueness works.
- At least one inactive user old enough for the batch process.

## 6. Data-model decisions required before implementation

1. Whether cancellation is an order lifecycle state separate from payment state.
2. Whether a customer created directly as `customer` receives `converted_at`, or only a Lead-to-Customer transition receives it.
3. Whether foreign keys use `RESTRICT`, `CASCADE` or application-managed deletion.
4. Whether customer email and phone uniqueness is enforced by database indexes, application logic, or both.
5. Exact numeric precision and maximum allowed value for order totals.
