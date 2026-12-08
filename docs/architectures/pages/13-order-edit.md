# Order Edit

- **Source section:** `No13.[User] Đơn hàng > Sửa`
- **Owner:** C
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Edit an existing current-user order without changing its immutable order code or owner.

## API boundary

The update query uses order ID plus session owner. Derived totals and payment invariants are recalculated server-side.

## Acceptance

- `user_id` and `order_code` are not update inputs.
- Editing an order cannot access another user's customer or order.
- Lead conversion behavior is deterministic when the order changes state.
