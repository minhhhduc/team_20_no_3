# No03 — Order Search

- **Source section:** `No11.[User] Đơn hàng > tìm kiếm`
- **Owner:** C
- **UI status:** Reference only; keep the assignment layout until Vue implementation.

## Page boundary

Search the current user's orders by customer, product, state and order-date range. Show totals across the full result set.

## API boundary

The API joins only same-owner customers and applies ownership before filtering and aggregation.

## Acceptance

- Totals are not limited to the visible page.
- Order deletion obeys the final retention and cancellation policy.
- Customer links never cross the user boundary.
