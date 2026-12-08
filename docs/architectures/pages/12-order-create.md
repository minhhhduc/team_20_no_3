# Order Create

- **Source section:** `No12.[User] Đơn hàng > Đăng ký`
- **Owner:** C
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Create one product/service order for a current-user customer.

## API boundary

The server calculates `total_amount`, validates payment values and creates the order plus lead conversion in one transaction.

## Acceptance

- A customer from another user cannot be selected by changing the request.
- `order_code` is generated once and protected by a user-scoped unique key.
- Cancelled orders do not convert leads or inflate revenue.
