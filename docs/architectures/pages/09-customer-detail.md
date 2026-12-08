# Customer Detail and Care

- **Source section:** `No9.[User] Khách hàng > Chi tiết`
- **Owners:** B for customer/order summary; C for care history.
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Show customer information, KPI cards, related orders and activity history. Activity create/delete is an embedded operation on this page.

## API boundary

Customer, activity and order queries all apply the same session owner. Activity writes update `next_contact_at` in the same transaction.

## Acceptance

- The page cannot be opened with another user's customer ID.
- Adding or deleting an activity keeps the cached next-contact value correct.
- The popup is advanced UI work; a page-level form is an acceptable mandatory fallback.
