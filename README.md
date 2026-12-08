# Vendl

**One Nigerian super-app for paying bills, shopping, selling, earning and managing money.**

Vendl puts a wallet, a bills hub, a protected marketplace, a gigs board, a TV service and a money manager into one product, with a full admin console behind it and a native mobile app on the way. It is built in plain PHP and MySQL, with no heavy framework, so it runs fast on ordinary hosting.

This is a **showcase repository**. The full codebase (1,200+ files) is private. This README covers everything Vendl does and how it was built, and `code/` holds a few real files from it.

---

## Screenshots

Screens from the running app (desktop). The account shown is a demo user.

| Home | My Money |
|---|---|
| ![Home](screenshots/home.png) | ![My Money](screenshots/money.png) |
| **Shop** | **Smart search: "phones under 300k"** |
| ![Shop](screenshots/shop.png) | ![Search](screenshots/search.png) |
| **A seller's storefront** | **Vendl TV** |
| ![Storefront](screenshots/storefront.png) | ![Vendl TV](screenshots/tv.png) |
| **Vendl Pro** | **Landing page** |
| ![Vendl Pro](screenshots/pro.png) | ![Landing](screenshots/landing.png) |

---

## Contents

1. [Wallet and payments](#1-wallet-and-payments)
2. [Bills and utilities](#2-bills-and-utilities)
3. [Shop: the marketplace](#3-shop-the-marketplace)
4. [Storefronts: selling on Vendl](#4-storefronts-selling-on-vendl)
5. [Vendl Escrow, orders and disputes](#5-vendl-escrow-orders-and-disputes)
6. [Chat and offers](#6-chat-and-offers)
7. [Vendl Pro and branded receipts](#7-vendl-pro-and-branded-receipts)
8. [Vendl TV](#8-vendl-tv)
9. [Vendl Gigs](#9-vendl-gigs)
10. [Bill Splits](#10-bill-splits)
11. [My Money](#11-my-money)
12. [Saving together: Vendl Save, Group Savings, Circles](#12-saving-together)
13. [Community, rewards and engagement](#13-community-rewards-and-engagement)
14. [Business tools](#14-business-tools)
15. [Trust, safety and security](#15-trust-safety-and-security)
16. [Admin console](#16-admin-console)
17. [Developer platform](#17-developer-platform)
18. [Mobile, accessibility and languages](#18-mobile-accessibility-and-languages)
19. [How it was built](#how-it-was-built)
20. [Code in this repo](#code-in-this-repo)

---

## 1. Wallet and payments

- **Vendl wallet:** one balance for everything in the app.
- **Add money:** dedicated virtual bank accounts and card/bank funding through payment-provider webhooks. Credits are checked by signature and processed exactly once, even if the provider sends the same event twice.
- **Vendl keypad and PIN:** every payment goes through the same keypad and PIN check.
- **Request Money:** ask anyone for money with a link.
- **Signed QR payments:** pay or get paid by scanning a QR code that can't be tampered with.
- **Payment links:** sellers share a link to get paid for anything.
- **Airtime to Cash:** turn spare airtime into wallet money. Each request goes through an admin review queue that can't credit twice.
- **Agent network:** assisted cash-in and cash-out through approved agents.
- **Activity and Receipt Vault:** a full transaction history, plus a vault that keeps every receipt.
- **Self-service reconciliation:** users can trace a delayed bank transfer with its reference.
- **Double-entry ledger:** every movement of money is recorded as balanced debit and credit entries, with reconciliation reports for the team.

## 2. Bills and utilities

- **Data and airtime** for MTN, Airtel, Glo and 9mobile (SME, corporate gifting and direct plans), with cashback.
- **Electricity:** prepaid and postpaid for the major distribution companies. The meter is verified first (name and address shown before you pay), and the token is kept in your history.
- **Cable TV:** DStv, GOtv and StarTimes, with smartcard verification.
- **School fees** and **Pay a Business** (partner payments).
- **Exam PINs:** WAEC, NECO and NABTEB result checkers.
- **Bulk SMS** with a custom sender name.
- **Print Data Cards** for resellers.
- **Bill reminders with Pay now:** a reminder opens the payment with your details already filled in, and paying marks it done.
- **Autopay** for recurring bills, with a spending cap.

## 3. Shop: the marketplace

![Shop: the marketplace](screenshots/shop.png)

- **Built for everyone, not one campus:** a location switcher (near you, everywhere, or a chosen state or area), with "near you" kept separate from "other places".
- **Natural-language search:**
  - "iPhone 13 under ₦300,000", "affordable furniture in Akure", "used generators", "laptop repair services".
  - Each search is turned into filters for price, place, condition (new, used, tokunbo, refurbished), verified sellers, deals and services, with synonyms and search suggestions.
- **Discovery page:**
  1. Popular categories.
  2. Popular near you.
  3. Best deals.
  4. Just arrived.
  5. Featured stores.
  6. Category shelves.
  7. Services near you.
  8. Recently viewed.
  9. Paging, so long lists load as you go.
- **Data hygiene:** test stores, duplicates and placeholder listings are filtered out of discovery automatically.
- **"Shop with confidence" panel:** explains Vendl Escrow step by step, using the real settings for hold times and deadlines.
- **Local Deals:** a deals feed with sponsored placements that need admin approval.
- **Buyer Requests:** post what you want and let sellers come to you, with escrow on the deal.
- **Restock alerts, ratings and reviews,** and each seller's typical response time.

## 4. Storefronts: selling on Vendl

![Storefronts: selling on Vendl](screenshots/storefront.png)

- **Your own store link:** a public storefront page with logo, banner, opening hours, location and reviews.
- **Guided store onboarding:** business documents are uploaded and kept private.
- **Seller dashboard:**
  - Products with variants and stock tracking.
  - Orders, revenue, buying rules and a store details editor.
- **Merchant point of sale** for in-person sales.
- **Customer CRM:** see your buyers and send them broadcasts.
- **Promotions:** coupons and discounts.
- **Featured products and featured stores:** paid placement in Shop, also included with Pro.
- **Settlements:**
  - Payout rules for merchant earnings.
  - Two-admin approval on payouts.
  - Downloadable statements.

## 5. Vendl Escrow, orders and disputes

- **Escrow on every order:** the buyer's money is held, not sent straight to the seller.
- **6-digit pickup code:** the seller enters the buyer's code (or scans its QR) at handover, which releases the money.
- **Automatic refunds:** if an order isn't collected before the deadline, a scheduled job refunds the buyer.
- **Dispute center:**
  - Buyers open a dispute within the dispute window.
  - Evidence uploads are stored privately and never served publicly.
  - Admins resolve the dispute and release or refund the money.
- **Orders page:** clear statuses (Pending, Paid, Ready for pickup, Completed, Cancelled) for buyers and sellers.

## 6. Chat and offers

- **Buyer–seller messaging**, opened from a product or an order.
- **Make an offer in chat:** buyers propose a price, and sellers accept, decline or counter.
- **Send prices and products in chat** as cards the buyer can tap to buy.
- **Photos in chat,** stored privately.
- **Order updates** posted into the conversation automatically.

## 7. Vendl Pro and branded receipts

![Vendl Pro and branded receipts](screenshots/pro.png)

- **Vendl Pro:** a subscription for sellers.
  - Monthly or yearly, paid from the wallet, with a free trial.
  - Lower fees per sale, free featured weeks, more listings and advanced analytics (conversion funnel, best hours, repeat buyers, CSV export).
  - A playful, hand-made Pro page, with a calculator showing what Pro saves you at your sales level.
- **Custom receipts with your logo:**
  - Seven receipt designs: classic, parlor, smiley, notebook (with a safety pin and sticky note), thermal taxi roll, taped slip and retro scoop.
  - Pro sellers upload their logo, pick a design and see a live preview.
- **Official Vendl receipt:** admins choose which of the seven designs Vendl itself uses.

## 8. Vendl TV

![Vendl TV](screenshots/tv.png)

- **A cinematic, always-dark TV screen** with three sections, **Live TV, Shows and Movies**, switched from a nav bar inside the hero.
- **Ambient background:** blurred colour from whatever is playing, behind full-width hero artwork.
- **Rows that overlap the hero,** a search button, and a subscription flow paid from the wallet.
- **Layout per tab managed in admin,** so the team can change what each section shows without code.

## 9. Vendl Gigs

- **A services marketplace:** post gigs, hire people and track gig orders.
- **My Gigs** dashboard for people offering services.
- **Gig files kept private**, shared only with the people on the order.
- **Services also show up in Shop** under "Services near you".

## 10. Bill Splits

- **Split any bill with friends:** equal shares or custom amounts, with an optional deadline.
- **Share by link** on WhatsApp, SMS or Telegram. Guests can pay their share from the link too.
- **Live progress:** a progress bar and the faces of everyone who has paid.
- **Settles automatically** when the split is fully funded. A scheduled job refunds everyone if the deadline passes unfunded.
- **Admin oversight** of active, completed and expired splits.

## 11. My Money

![My Money](screenshots/money.png)

A full money manager. Every figure is honest about where it comes from.

- **Tracked net cash flow** for any month: money in, money out, net and cashback.
  - Each figure is split into **Vendl transactions** and **money you logged yourself**, and bank accounts are clearly marked "not connected".
  - It never pretends that ₦0 recorded means ₦0 spent.
- **Quick actions:** Log money, New goal, Budget, Add bill.
- **Budgets:**
  - One-tap categories: Food & groceries, Transport, Airtime & data, Shopping, Rent, Entertainment, Utilities, Healthcare, Business, or a custom name.
  - Suggestions built from your real spending.
  - "About ₦X a day" daily allowance.
  - Alerts at 50%, 75%, 90% or over the limit, as you choose.
  - Roll-over only when you turn it on.
- **Savings goals:**
  - Templates: phone, rent, travel, start a business, emergency fund.
  - Target date with a daily, weekly or monthly plan, and add any amount.
  - Pause and edit, milestone notices, and a weekly saving streak.
- **Payment planner:** one-off and repeating bills.
  - Linked to a budget, with one reminder before, one on the day and one if overdue.
  - Mark paid with the actual amount.
- **Log money in seconds:**
  - Spent or received, category (remembered and suggested), cash or bank, date and note.
  - An optional receipt photo, stored privately.
  - Every entry can be edited.
- **Insights that show their working:**
  - Spending vs the same days last month, biggest category, average daily spend, bills due this week, a budget near its limit, goal progress and best month.
  - Each insight says which transactions and dates it is based on, and only appears when the data is complete.
- **More:**
  - Spending calendar.
  - Money health checklist.
  - CSV export of any month.
  - A Sunday "Here's what happened to your money this week" summary and a monthly recap.
- **Rewards & cashback:** total earned, moved to wallet, available, how it's calculated, which payments count, and one tap to move it to the wallet.

## 12. Saving together

- **Vendl Save:**
  - Goals that hold real money apart from your wallet, with an optional lock.
  - Auto-save on a schedule, round-up savings on purchases, and projections.
- **Group Savings (Ajo):** rotating group contributions, the way savings groups already work in Nigeria.
- **Vendl Circles:** neighbourhood and community groups.

## 13. Community, rewards and engagement

- **Cashback** on qualifying payments, boosted by badges.
- **Badges:** early-user and achievement badges, with automatic award rules and cashback perks.
- **Streaks** for regular use.
- **Challenges** with rewards.
- **Invite & Earn:** a referral programme with abuse guardrails.
- **Events & Tickets:** sell and scan QR tickets.
- **Notifications:** an in-app bell, push notifications and a multi-provider email engine with tracking and a send queue.

## 14. Business tools

- Merchant POS, inventory with variants and stock movements, customer CRM and broadcasts, coupons and promotions, payment links, settlements and statements.
- **Pay a Business:** partner and institution payments, with a schools directory.

## 15. Trust, safety and security

- **Tiered KYC:** identity verification where identity numbers are stored hashed, not in plain text.
- **Risk intelligence:** velocity monitoring and alerts on unusual activity.
- **Report a Scam** and community safety tools.
- **Help & Support:**
  - A support desk with response-time targets and satisfaction ratings.
  - An AI help assistant.
  - A WhatsApp support hub.
- **Security throughout:**
  - CSRF protection and idempotency keys on every payment.
  - Rate limits.
  - One-time-code step-up for sensitive actions.
  - Device and session management.
  - Role-based admin access with maker-checker (a second admin approves risky actions).
  - Private file storage that the web server never serves.
  - Webhook signature checks with retries, a dead-letter queue and manual replay.
- **Hardening work:** closed every path where a signed-in user could credit a wallet, and removed hard-coded passwords.
- **Zero-lending compliance:** Vendl never lends money, and the rules are built in.

## 16. Admin console

57 admin pages, including:

- **Users and roles:**
  - Users, usernames, team and roles, and moderators.
  - Audit trail, request trace view, security, risk and KYC.
- **Commerce:**
  - Stores, storefront review and marketplace settings.
  - The Shop page editor (banner, promos, featured).
  - Orders and disputes.
- **Money:**
  - Payouts, settlements, ledger and reconciliation.
  - Revenue and settlement reports, and CSV exports.
- **Services:**
  - Data plans and networks, with live price and margin control.
  - Service health and provider alerts, airtime-to-cash queue and agents.
- **Features:**
  - Vendl TV layouts and Vendl Pro settings.
  - Official receipt design.
  - Badges, challenges, referrals, deals, promotions, partners and schools.
- **Platform:**
  - Webhooks and integrations, payment credentials, email, support and AI support.
  - Waitlist exports.
- **Launch controls:** feature flags to switch features on when they're ready, plus a safe scheduled-job runner.
- **Ctrl+K search** across the whole console.

## 17. Developer platform

- **Public API docs** for wallet balance, airtime, data and electricity, with examples in cURL, Node.js and Python.
- **API sandbox** with test wallets, so no real money moves.
- **SDK guides** and a **webhook verification guide**.

## 18. Mobile, accessibility and languages

- **Mobile web app** with a bottom dock, installable as a PWA, with offline caching and an offline banner.
- **Native app in progress:** React Native with Expo (Buy Data, Stores, store profiles).
- **Accessibility:** reusable accessible components, keyboard navigation and reduced-motion support.
- **Languages:** English, **Yorùbá** and **Nigerian Pidgin**.
- **Low-data mode** for slow or expensive connections.
- **Light and dark themes** everywhere.

---

## How it was built

I started Vendl on my own in plain PHP and MySQL. **About half of it was built by hand before I started using Claude Code.**

After that I worked with [Claude Code](https://claude.com/claude-code) as a pair programmer:

1. I described a feature in plain words, often with screenshots of designs I liked: a TV app, receipt styles, a playful pet-card UI.
2. Claude read the codebase, planned the change, built it, and tested it in a browser and from the command line.
3. It committed the work with a clear message, and I reviewed it, sent it back or changed direction.

I made the product and design decisions. For example, I changed the Shop from campus-only to working for everyone, insisted that My Money never claims to know spending it can't see, and asked for a hand-drawn, playful style. Claude sped up building, testing and debugging, and caught real bugs along the way.

The work shipped in phases: core payments; security hardening; savings and reminders; community features; business tools; trust and safety; accessibility and languages; then storefronts, Pro, Vendl TV, the new Shop and My Money.

**Stack:**
- **Backend:** PHP with PDO and MySQL (InnoDB, transactional), plus scheduled jobs.
- **Front end:** Tailwind CSS and vanilla JavaScript, with no front-end framework.
- **Mobile:** React Native with Expo.
- **Hosting:** Apache, with WAMP for local development and cPanel for deployment.

---

## Code in this repo

| File | What it shows |
|---|---|
| `code/app/includes/shop_search_helper.php` | Turns a natural search ("affordable furniture in Akure", "laptops under 200k") into structured filters, and keeps test and placeholder listings out of Shop. Includes a self-test. |
| `code/app/includes/money_helper.php` | My Money: one month of tracked money kept apart by source, insights that state their basis, saving streaks and a health checklist. Includes a self-test. |
| `code/components/receipt-paper.php` | One receipt component rendered in seven paper styles, with the seller's logo and a decorative barcode. |
| `code/assets/css/receipts.css` | The seven receipt looks. |
| `code/assets/css/money-play.css` | The hand-made, playful paper look of the My Money page. |

These files depend on the rest of the app (database connection, shared helpers), so they are here to read, not to run on their own. The search helper's self-test does run standalone:

```bash
php -d zend.assertions=1 -d assert.exception=1 code/app/includes/shop_search_helper.php
```

---

© Vendl. All rights reserved. Shared for viewing only.
