# No03 — Customer Import

- **Source section:** `No10.[User] Khách hàng > Import CSV`
- **Owner:** B
- **UI status:** Reference only; keep the assignment layout until Vue implementation.

## Page boundary

Upload, validate and preview customer rows, then insert/update accepted rows in one transaction.

## API boundary

Use a multipart upload endpoint and a server-side preview token/session state. The import contract must be compatible with the chosen export format.

## Acceptance

- File size, encoding, header, row count and row fields are validated server-side.
- Ambiguous duplicate matches are rejected instead of updating an arbitrary customer.
- Any write failure rolls back the entire accepted batch.
