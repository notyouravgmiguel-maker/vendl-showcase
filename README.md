# Vendl

Vendl is a Nigerian payments and shopping app: one wallet for airtime, data and bills, a marketplace where anyone can open a store, and tools to keep track of your money.

This is a **showcase repository**. The full app lives in a private repo. This one explains what Vendl does and how it was built, with a few self-contained pieces of real code from it.

## What it does

- **Pay bills:** airtime, data, cable TV, electricity and exam PINs from one Vendl wallet, with cashback on every qualifying payment.
- **Shop with Vendl Escrow:** the buyer's money is held until they confirm the order. Uncollected orders are refunded automatically.
- **Sell:** anyone can open a store with its own link, chat with buyers, take offers and issue branded receipts.
- **Smart search:** natural searches like "iPhone 13 under ₦300,000" or "used generators near me" are turned into filters for price, location, condition and verified sellers.
- **My Money:**
  - Tracked cash flow that keeps Vendl transactions and money you logged yourself clearly apart.
  - Budgets with alerts.
  - Savings goals with a contribution plan.
  - Bill reminders.
  - Insights that say what data they're based on.
- **Also:** Vendl TV, gigs, split bills, Vendl Pro for sellers, and a developer API.

## How it was built

I started Vendl on my own in plain PHP and MySQL. **About half of it was built by hand before I started using Claude Code.**

After that I worked with [Claude Code](https://claude.com/claude-code) as a pair programmer:

1. I described a feature in plain words, often with screenshots of designs I liked.
2. Claude read the codebase, made the change and tested it in a browser.
3. It committed the work, and I reviewed it.

I made the product and design decisions and pushed back when something didn't fit. One example is changing the shop from campus-only to working for everyone. Claude sped up the building and debugging.

**Stack:** PHP, MySQL (PDO), Tailwind CSS, vanilla JavaScript, running on Apache (WAMP for local development).

## Code in this repo

| File | What it shows |
|---|---|
| `code/app/includes/shop_search_helper.php` | Turns a natural search ("affordable furniture in Akure", "laptops under 200k") into structured filters, plus clean-up of test and placeholder listings. Includes a self-test. |
| `code/app/includes/money_helper.php` | My Money: one month of tracked money kept apart by source, insights that state their basis, saving streaks and a health checklist. Includes a self-test. |
| `code/components/receipt-paper.php` | One receipt component rendered in seven paper styles, with the seller's logo and a decorative barcode. |
| `code/assets/css/receipts.css` | The seven receipt looks: classic, parlor, smiley, notebook, thermal, taped and scoop. |
| `code/assets/css/money-play.css` | The hand-made, playful paper look of the My Money page. |

These files depend on the rest of the app (database connection, shared helpers), so they are here to read, not to run on their own.

## Run the self-tests

With PHP 7.4 or newer, the two helpers check themselves when run directly. For example:

```bash
php -d zend.assertions=1 -d assert.exception=1 code/app/includes/shop_search_helper.php
```

`money_helper.php` needs the app's `insights_helper.php` to load, so it only runs inside the full project.

---

© Vendl. All rights reserved. Shared for viewing only.
