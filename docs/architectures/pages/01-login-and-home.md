# Login and Home

- **Source section:** `No1.Login + Home`
- **Owner:** A
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

One login entry supports user email and admin `login_id`. After authentication, the API returns the role and the frontend renders the matching home page.

## Responsibilities

- `auth.php` owns session creation, role separation and status checks.
- User home receives follow-up and unpaid-order reminder data from C-owned endpoints.
- Admin home exposes only administration information.

## Acceptance

- User and admin sessions cannot access each other's pages.
- A locked user is rejected on the next request.
- Login errors do not reveal which account table was matched.
