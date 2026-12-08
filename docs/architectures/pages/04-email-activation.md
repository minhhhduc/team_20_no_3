# Email Activation

- **Source section:** `No4.[User] Kích hoạt email`
- **Owner:** A
- **UI status:** The assignment UI is illustrative only. Layout, styling, navigation and message wording may be adapted while preserving business rules and authorization.

## Page boundary

Consume a single-use activation token, validate expiry and activate the user without requiring an existing session.

## API boundary

The email link must target a documented API endpoint or a Vue route that calls the API. The final route must not be hard-coded to `localhost`.

## Acceptance

- Expired, missing and reused tokens fail safely.
- Activation clears the token and changes status atomically.
- The response does not expose another user's account details.
