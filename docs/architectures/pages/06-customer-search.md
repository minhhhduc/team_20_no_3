# Customer Search

- **Source section:** `No6.[User] Khách hàng > tìm kiếm`
- **Owner:** B
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Search the current user's customers by keyword, type, creation range and follow-up status. Show order count, revenue and actions.

## API boundary

The API applies `user_id = :uid` before joins and calculates totals across all matching rows, not only the current page.

## Acceptance

- Another user's customer never appears in search or aggregates.
- Date boundaries are explicit and tested.
- Delete is blocked when the customer has any order.
