# Partner Fixed Sales Margin (`sales_margin`)

## 1. Deployment reminder — run the migration!

Before using this feature on the target machine, add the `sales_margin` column to the `partners` table:

```bash
cd api
bin/cake migrations migrate
```

Or run the SQL directly:

```sql
ALTER TABLE partners ADD COLUMN sales_margin DECIMAL(5,2) NULL DEFAULT NULL;
```

Then rebuild the frontend if needed:

```bash
yarn build
```

## 2. How to use

A partner can have an optional **Fix árrés %** (`sales_margin`). When set, it overrides every buyer group's default margin percentage for products purchased from that partner.

- **New partner (`Új partner`):** Enter a percentage in **Fix árrés %** (e.g. `25` or `12.5`), or leave it empty to keep using each buyer group's percentage.
- **Existing partner (`ViewPartner`):** Click the **Fix árrés %** field below the partner's group name to edit it inline. Clear the field and save to revert back to buyer group percentages (`NULL`).
- **Purchase invoice (`Új bizonylat`):** When recording a purchase (`Beszerzés`) from a partner with a fixed `sales_margin`, every buyer group's suggested selling price is automatically calculated as:

  `purchase_price * (1 + sales_margin / 100)`

  (and updates automatically if you change the purchase price). If `sales_margin` is empty, each buyer group's own percentage is used as before.
