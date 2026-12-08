# Admin User Search

- **Source section:** `No2.[Admin] Quản lý user > tìm kiếm`
- **Owner:** A
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Admin-only search and actions for users: filter, lock/unlock, delete when allowed and process reset requests.

## API boundary

Every action requires the admin session and uses a server-side user ID. Reset email delivery goes through `mail.php`.

## Acceptance

- A user session receives 403 and cannot call admin actions.
- Lock/unlock updates only the expected current status.
- Delete and reset operations are protected against concurrent admin actions.
