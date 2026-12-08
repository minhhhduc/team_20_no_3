# No03 — Customer Create

- **Source section:** `No7.[User] Khách hàng > Đăng ký`
- **Owner:** B
- **UI status:** Reference only; keep the assignment layout until Vue implementation.

## Page boundary

Create a lead or customer with normalized contact data, optional code and notes.

## API boundary

The server derives `user_id`, validates at least one contact value and generates a code with a unique-key retry strategy.

## Acceptance

- Email and phone uniqueness is scoped to the current user and enforced by the database.
- Direct customer creation follows the final `converted_at` decision.
- Client-provided totals or ownership fields are ignored.
