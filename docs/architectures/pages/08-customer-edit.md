# Customer Edit

- **Source section:** `No8.[User] Khách hàng > Sửa`
- **Owner:** B
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Edit the selected customer while preserving ownership and applying the same validation as create.

## API boundary

The update query includes both customer ID and session owner. Duplicate checks exclude the record being edited.

## Acceptance

- `user_id` is never updated from the form.
- An unchanged email, phone or code is not reported as a duplicate of itself.
- Lead/customer reversal follows the final business rule and does not silently corrupt `converted_at`.
