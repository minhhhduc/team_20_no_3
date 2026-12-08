# No03 — Reports

- **Source section:** `No14.[User] Báo cáo`
- **Owner:** C
- **UI status:** Reference only; table/KPI output is mandatory and Chart.js is advanced work.

## Page boundary

Return monthly customer, conversion, revenue, paid, order, receivable and top-customer data for the current user.

## API boundary

The API returns the complete month series, including zero-value months. The frontend may render Chart.js later without changing the data contract.

## Acceptance

- The conversion formula and zero-denominator behavior are explicitly decided.
- The report documents that revenue/paid values are grouped by order date when no payment table exists.
- Cancelled orders and cross-user rows are excluded consistently.
