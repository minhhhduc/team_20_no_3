# User Profile

- **Source section:** `No5.[User] Hồ sơ`
- **Owner:** A
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Show and update the current user's name/avatar and change the current password.

## API boundary

Profile lookup derives the user ID from the session. Avatar changes use a validated multipart endpoint and generated storage names.

## Acceptance

- A user cannot pass another ID to read or update a profile.
- Password changes use the current password and regenerate the session ID.
- Old avatar cleanup is defined and does not delete another user's file.
