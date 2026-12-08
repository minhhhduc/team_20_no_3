# User Registration

- **Source section:** `No3.[User] Đăng ký`
- **Owner:** A
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Collect email, password, display name and optional avatar, then create an inactive user and send an activation message.

## API boundary

Use JSON for text fields and a separate multipart upload flow for the avatar. The server hashes the password and owns the activation token.

## Acceptance

- Password confirmation is never rendered as plaintext in the confirmation step.
- Duplicate email handling does not reveal account existence.
- A mail failure leaves a defined, recoverable registration state.
