# Cigarholic store management guide

For the store manager: how to run the shop from WP admin, task by task.

This is the manager handbook (feature ORD-05). The Vietnamese edition, [store-guide.vi.md](store-guide.vi.md), has the same section numbers and facts: change both in the same pull request. Business facts such as addresses, prices, rates and time windows are not copied here; the guide says where each one is set. There are no screenshots yet.

## Contents

- [1. Getting started](#1-getting-started)
  - [1.1 The two copies of the store](#11-the-two-copies-of-the-store)
  - [1.2 Log in and log out](#12-log-in-and-log-out)
  - [1.3 Two-factor authentication](#13-two-factor-authentication)
  - [1.4 Use WP admin in Vietnamese or English](#14-use-wp-admin-in-vietnamese-or-english)
  - [1.5 The dashboard and the main menu](#15-the-dashboard-and-the-main-menu)
  - [1.6 Roles and what each can do](#16-roles-and-what-each-can-do)
  - [1.7 What you should not change](#17-what-you-should-not-change)
  - [1.8 Coming soon](#18-coming-soon)
  - [1.9 Store time](#19-store-time)
- [2. Products](#2-products)
  - [2.1 Before you add a product](#21-before-you-add-a-product)
  - [2.2 Simple or variable product](#22-simple-or-variable-product)
  - [2.3 Add a simple product](#23-add-a-simple-product)
  - [2.4 Add a variable product](#24-add-a-variable-product)
  - [2.5 Categories (collections)](#25-categories-collections)
  - [2.6 Attributes](#26-attributes)
  - [2.7 SKU: the product code](#27-sku-the-product-code)
  - [2.8 The specification table](#28-the-specification-table)
  - [2.9 Compliance fields (private)](#29-compliance-fields-private)
  - [2.10 Shipping class, weight and size](#210-shipping-class-weight-and-size)
  - [2.11 Pictures and alt text](#211-pictures-and-alt-text)
  - [2.12 Price and sale price](#212-price-and-sale-price)
  - [2.13 Visibility](#213-visibility)
  - [2.14 Edit, duplicate and delete](#214-edit-duplicate-and-delete)
  - [2.15 Check your product](#215-check-your-product)
- [3. Stock, bulk changes and product data files](#3-stock-bulk-changes-and-product-data-files)
  - [3.1 How stock works](#31-how-stock-works)
  - [3.2 Set or correct stock](#32-set-or-correct-stock)
  - [3.3 Low and out of stock](#33-low-and-out-of-stock)
  - [3.4 Backorders](#34-backorders)
  - [3.5 Change many products at once](#35-change-many-products-at-once)
  - [3.6 Export products to a file](#36-export-products-to-a-file)
  - [3.7 Import products from a file](#37-import-products-from-a-file)
  - [3.8 Sample products](#38-sample-products)
- [4. Orders](#4-orders)
  - [4.1 What each status means](#41-what-each-status-means)
  - [4.2 From payment to delivery](#42-from-payment-to-delivery)
  - [4.3 Find orders](#43-find-orders)
  - [4.4 Read an order](#44-read-an-order)
  - [4.5 Change an order](#45-change-an-order)
  - [4.6 Order notes](#46-order-notes)
  - [4.7 Create an order by hand](#47-create-an-order-by-hand)
  - [4.8 Ship an order: tracking number and shipping email](#48-ship-an-order-tracking-number-and-shipping-email)
  - [4.9 Correct or remove a shipment](#49-correct-or-remove-a-shipment)
  - [4.10 When you will ship later than promised](#410-when-you-will-ship-later-than-promised)
  - [4.11 Failed and unpaid orders](#411-failed-and-unpaid-orders)
  - [4.12 Cancel an order](#412-cancel-an-order)
  - [4.13 Print and export orders](#413-print-and-export-orders)
- [5. Refunds, cancellations and disputes](#5-refunds-cancellations-and-disputes)
  - [5.1 Two kinds of refund button](#51-two-kinds-of-refund-button)
  - [5.2 Full refund](#52-full-refund)
  - [5.3 Partial refund](#53-partial-refund)
  - [5.4 Cancel an order](#54-cancel-an-order)
  - [5.5 Disputes and chargebacks](#55-disputes-and-chargebacks)
  - [5.6 Refund did not arrive](#56-refund-did-not-arrive)
- [6. Customers and privacy](#6-customers-and-privacy)
  - [6.1 Accounts and guests](#61-accounts-and-guests)
  - [6.2 Find a customer](#62-find-a-customer)
  - [6.3 Change an address or help with an account](#63-change-an-address-or-help-with-an-account)
  - [6.4 Personal data requests](#64-personal-data-requests)
  - [6.5 Email signups](#65-email-signups)
  - [6.6 Keeping customer data safe](#66-keeping-customer-data-safe)
- [7. Payments](#7-payments)
  - [7.1 The two providers](#71-the-two-providers)
  - [7.2 Where the truth is](#72-where-the-truth-is)
  - [7.3 Test mode and live mode](#73-test-mode-and-live-mode)
  - [7.4 Payouts and fees](#74-payouts-and-fees)
  - [7.5 What you may and may not change](#75-what-you-may-and-may-not-change)
  - [7.6 Payment problems](#76-payment-problems)
- [8. Shipping](#8-shipping)
  - [8.1 Where we ship](#81-where-we-ship)
  - [8.2 Zones, methods and classes](#82-zones-methods-and-classes)
  - [8.3 Changing rates and free shipping](#83-changing-rates-and-free-shipping)
  - [8.4 The ship time](#84-the-ship-time)
  - [8.5 Package weight and size](#85-package-weight-and-size)
  - [8.6 Tracking and delivery problems](#86-tracking-and-delivery-problems)
  - [8.7 Warehouse hand-off](#87-warehouse-hand-off)
- [9. Sales tax](#9-sales-tax)
  - [9.1 How tax is set up](#91-how-tax-is-set-up)
  - [9.2 Seeing tax](#92-seeing-tax)
  - [9.3 Product tax settings](#93-product-tax-settings)
- [10. Coupons and promotions](#10-coupons-and-promotions)
  - [10.1 Sale price or coupon](#101-sale-price-or-coupon)
  - [10.2 Create a coupon](#102-create-a-coupon)
  - [10.3 End or change a coupon](#103-end-or-change-a-coupon)
  - [10.4 Plan a promotion](#104-plan-a-promotion)
  - [10.5 What the store cannot do](#105-what-the-store-cannot-do)
- [11. Emails](#11-emails)
  - [11.1 Emails customers get](#111-emails-customers-get)
  - [11.2 Emails staff get](#112-emails-staff-get)
  - [11.3 Why customer emails are in English](#113-why-customer-emails-are-in-english)
  - [11.4 View and reword an email](#114-view-and-reword-an-email)
  - [11.5 An email did not arrive](#115-an-email-did-not-arrive)
- [12. Website content](#12-website-content)
  - [12.1 Pages](#121-pages)
  - [12.2 Edit a page](#122-edit-a-page)
  - [12.3 Journal posts](#123-journal-posts)
  - [12.4 Menu, header, footer and design](#124-menu-header-footer-and-design)
  - [12.5 Colours and readability](#125-colours-and-readability)
  - [12.6 Pictures and files (media library)](#126-pictures-and-files-media-library)
  - [12.7 Announcement bar](#127-announcement-bar)
  - [12.8 Contact form](#128-contact-form)
  - [12.9 Search engines (SEO)](#129-search-engines-seo)
  - [12.10 Cookie notice](#1210-cookie-notice)
- [13. Analytics and reports](#13-analytics-and-reports)
  - [13.1 The reports](#131-the-reports)
  - [13.2 Choose a period](#132-choose-a-period)
  - [13.3 Download a report](#133-download-a-report)
  - [13.4 Stock report](#134-stock-report)
  - [13.5 Where sales come from](#135-where-sales-come-from)
  - [13.6 Google Analytics](#136-google-analytics)
- [14. Customer service, reviews and returns](#14-customer-service-reviews-and-returns)
  - [14.1 Where messages arrive](#141-where-messages-arrive)
  - [14.2 Answering well](#142-answering-well)
  - [14.3 Product reviews](#143-product-reviews)
  - [14.4 Returns and exchanges](#144-returns-and-exchanges)
  - [14.5 Damaged or missing parcels](#145-damaged-or-missing-parcels)
- [15. Maintenance](#15-maintenance)
  - [15.1 WooCommerce status](#151-woocommerce-status)
  - [15.2 Scheduled actions](#152-scheduled-actions)
  - [15.3 Logs](#153-logs)
  - [15.4 Updates](#154-updates)
  - [15.5 Backups](#155-backups)
  - [15.6 If the site is down](#156-if-the-site-is-down)
  - [15.7 Accounts and access](#157-accounts-and-access)
- [16. Checklists](#16-checklists)
  - [16.1 Every day](#161-every-day)
  - [16.2 Every week](#162-every-week)
  - [16.3 Every month](#163-every-month)
  - [16.4 Launch day](#164-launch-day)
  - [16.5 Before a sale or holiday](#165-before-a-sale-or-holiday)
- [17. Troubleshooting](#17-troubleshooting)
  - [17.1 Logging in](#171-logging-in)
  - [17.2 Screens and language](#172-screens-and-language)
  - [17.3 Products and stock](#173-products-and-stock)
  - [17.4 Orders and payments](#174-orders-and-payments)
  - [17.5 Settings that revert](#175-settings-that-revert)
  - [17.6 What to tell a developer](#176-what-to-tell-a-developer)
- [18. Glossary](#18-glossary)
  - [18.1 Terms in English and Vietnamese](#181-terms-in-english-and-vietnamese)

## How to read this guide

- Menu paths are written like this: **WooCommerce → Orders**.
- Menu items, field names and buttons are written in **bold** as the screen shows them when your profile language is English; bold also marks important warnings. In Vietnamese the same screens use Vietnamese labels, listed in the [Vietnamese edition](store-guide.vi.md) and the [glossary](#18-glossary).
- **Not active yet** marks something that is planned or built but not working on the store today.
- **To confirm on staging** marks a screen or behaviour that was described from the code and has not been checked on a running copy of this store.

## State of the store when this was written (December 2026)

- The store has not opened. Visitors see a "coming soon" page; staff who are logged in see the whole shop.
- Card and PayPal payments, sales tax, delivery of emails, the cookie notice and Google Analytics are not set up yet.
- There are no real products yet. The test copy of the site (called staging) has sample products.
- Tracking numbers with the shipping email, and WP admin in Vietnamese, are on the live site since release v0.5.0 (27 December 2026).

## 1. Getting started

### 1.1 The two copies of the store

There are two separate copies of the website. The **live site** is what customers will see. **Staging** is a practice copy with sample products, used to try things before they reach customers. What you change on one does not change the other: products, orders, pages and settings are separate. Practise on staging. Staging asks for a shared staging password before it shows the login page; that is not your own account. Ask the owner for both addresses.

### 1.2 Log in and log out

1. Open your store's address followed by `/wp-admin`. You are taken to the login page.
2. Type your username or email address and your password, then click **Log In**. If you set up two-factor, type the six-digit code next.
3. To leave, point at your name at the top right and click **Log Out**. Always log out on a shared computer.

Never share your account. Each person has their own, so the store can tell who did what.

**Forgot your password?** Click **Lost your password?** on the login page. The reset link comes by email, and email delivery is **not active yet**, so until then ask an administrator to set a new password for you.

### 1.3 Two-factor authentication

Two-factor means the site asks for your password and then a six-digit code from your phone. It protects the store if your password is stolen.

Set up two-factor now; it is required before the store opens. If your site shows a yellow notice with a deadline, set it up before the deadline, otherwise only your own profile opens until you do.

To set it up:

1. Install an authenticator app on your phone (for example Google Authenticator, Microsoft Authenticator, 1Password or Authy).
2. Open **Users → Profile** and go to **Two-Factor Options**.
3. At **Authenticator App**, scan the QR code with the app, type the six-digit code it shows and click **Verify**.
4. At **Recovery Codes**, generate new codes and save them in a password manager. Each code works once and gets you in if you lose your phone.
5. Click **Update Profile**, log out and log in again to check that the code is asked for.

**Lost your phone?** Use a recovery code on the code screen. If you have none, ask an administrator to switch two-factor off for your account, then set it up again.

### 1.4 Use WP admin in Vietnamese or English

The language of the admin screens is a setting of your own account. It changes nothing for other people and never changes what customers see: the shop, checkout and every customer email stay in English.

1. Open **Users → Profile**.
2. At **Language**, choose **Tiếng Việt** and click **Update Profile**.
3. To go back, choose **Site Default** or **English (United States)** and save.

**Switch to English before you create a shipping method, a page, a pattern or a template.** WordPress and WooCommerce fill in some default texts in the language of your screen and save them, so customers would see Vietnamese (for example a shipping method named "Miễn phí vận chuyển"). Afterwards check that every title customers can see is in English.

Screens with no Vietnamese translation stay English: Stripe, PayPal, Stripe Tax, Google Analytics, Complianz (cookie notice) and Redis Object Cache. Two Factor is translated only in part; FluentSMTP and SEOPress are mostly translated. Product words such as SKU, humidor, Prop 65 and HTS stay as they are.

### 1.5 The dashboard and the main menu

The left menu is where everything starts. What you see depends on your role.

| Menu | What you do there |
|---|---|
| **Dashboard** | The first screen after logging in |
| **Posts** | Journal articles |
| **Media** | Pictures and files |
| **Pages** | Pages such as About, FAQ and the policy pages |
| **Comments** | Comments on posts and pages (product reviews are under **Products → Reviews**) |
| **WooCommerce** | **Home**, **Orders**, **Customers**, **Signups**, **Announcement bar**, **Contact form**, **Settings**, **Status** |
| **Products** | Products, **Categories**, **Tags**, **Occasions**, **Attributes**, **Reviews** |
| **Payments** | Payment providers |
| **Analytics** | Sales and stock reports |
| **Marketing** | **Coupons** |
| **Users** | Your profile and customer accounts |

The dark bar at the top has a link to the shop. Use it to see a change the way a customer sees it. To see the site exactly as a visitor does, open it in a private browser window: you then see the coming-soon page until the store opens.

### 1.6 Roles and what each can do

| Role (Vietnamese) | Who | Can | Cannot |
|---|---|---|---|
| **Administrator** (Quản lý) | Owner and developers | Everything, including site design, menus, plugin settings and personal-data requests | |
| **Shop manager** (Quản lý cửa hàng) | Store manager | Products, orders, refunds, coupons, reports, customer accounts, pages, journal posts, pictures, reviews, the store's own screens (signups, announcement bar, contact form) and WooCommerce settings | Plugins, themes, updates, the Site Editor and menus, general WordPress settings, personal-data export and erase |
| **Customer** (Khách Hàng) | Shoppers with an account | Their own orders and addresses | WP admin |

Note that the Vietnamese screens call the Administrator "Quản lý" and the Shop manager "Quản lý cửa hàng". They are different roles.

A shop manager can open the WooCommerce settings, including payments. Being able to open a screen does not mean you should change it: see 1.7.

### 1.7 What you should not change

Much of the store's configuration is kept in the program code and put back every time a new version is installed (this is called provisioning). A change made by hand in these places is lost at the next release. Ask a developer for a change instead.

| Where | Put back automatically |
|---|---|
| General settings | Site title and tagline, time zone, date and time format, permalinks, comments closed by default, new comments held for approval |
| **WooCommerce → Settings → General** and **Products** | Store address, currency, selling and shipping to the United States only, pounds and inches, stock management, 60-minute stock hold, low-stock level and alert address, review rules |
| **Accounts & Privacy** and checkout | Guest checkout, account creation at checkout, phone required, coupons on |
| **Shipping** | The zones, their countries and states, and the **Flat rate** method with its costs |
| **Tax** | Taxes on, prices entered and shown without tax, tax based on the shipping address |
| **Emails** | Sender name and address, footer, colours, header logo, which order emails are on, who receives the staff notices |
| **Site visibility** | Coming soon, until the owner decides to open |
| SEO plugin | The title and description templates, sitemap and company details |
| Menus, logo, site icon | The main menu, the logo and the browser icon |

Yours to change, and kept across releases: products and everything about them, orders, coupons, the text and status of pages and journal posts, **Ship time**, **Announcement bar**, **Contact form** recipient and subject, and the subject, heading and additional content of emails.

### 1.8 Coming soon

While **WooCommerce → Settings → Site visibility** is **Coming soon**, visitors see only the launch page with its email signup form. Logged-in staff see the whole shop. Do not switch it to **Live**: only the owner decides when the store opens, and a switch made here is undone at the next release.

### 1.9 Store time

The store runs on US Eastern Time. Vietnam is 11 hours ahead of it from March to November and 12 hours ahead the rest of the year. Dates and times in WP admin, sale start and end dates and the announcement bar use store time. The signups list is shown in UTC (Vietnam is 7 hours ahead of UTC).

## 2. Products

### 2.1 Before you add a product

Collect these first: name; short and long description; photos; price; SKU; stock quantity; category; attributes; measurements and weight; specifications; wood species and country of harvest; shipping class. Cigarholic sells humidors, cigar boxes and accessories, never cigars, tobacco or nicotine. Write "Handcrafted in Vietnam"; never write anything that suggests a product is made in the USA. Do not use pictures that show cigars, tobacco or smoke. Product names and descriptions are written in English.

### 2.2 Simple or variable product

- A **simple product** has one version, one price, one stock number.
- A **variable product** has options that each have their own SKU, price and stock. In this store only two things may make variations: **finish** and size. A size attribute does not exist yet (see 2.6): ask a developer before you need one. Everything else is plain information.
- Two sizes with different cigar capacity are two separate products, because the specification table belongs to the product.

### 2.3 Add a simple product

1. Open **Products → Add new product**.
2. Type the name (in English).
3. Write the long description in the large box and the short description in **Product short description**. The short description (about 150 characters) is also what Google shows.
4. In **Product data** choose **Simple product**.
5. Tab **General**: fill **Regular price** in US dollars, without tax.
6. Tab **Inventory**: fill the **SKU** (see 2.7), the barcode (**GTIN, UPC, EAN, or ISBN**, optional), tick stock tracking and type the **Quantity** (see [chapter 3](#3-stock-bulk-changes-and-product-data-files)).
7. Tab **Shipping**: weight in pounds, length, width and height in inches, and the **Shipping class** (see 2.10).
8. Tab **Attributes**: add the attributes (2.6).
9. Tab **Specifications**: fill the measurements and compliance fields (2.8, 2.9).
10. In the right column: tick the category, add occasions, set the **Product image** and **Product gallery** (2.11).
11. Click **Save draft**, then **Preview** to check the page. When it is right, click **Publish**.

**Linked products (optional):** in **Product data → Linked Products**, **Upsells** are better alternatives to the product you are editing and **Cross-sells** are add-ons. Cross-sells are meant to show in the cart; the current product page design has no upsell section. Both are **to confirm on staging**.

### 2.4 Add a variable product

1. Start as in 2.3 and choose **Variable product** in **Product data**.
2. Tab **Attributes**: add **Finish**, choose the values, tick **Visible on the product page** and **Used for variations**, then **Save attributes**.
3. Add the other attributes without **Used for variations**.
4. Tab **Variations**: click **Generate variations**, or **Add manually**.
5. Open each variation and fill its own **SKU**, **Regular price**, stock quantity and picture. Leave weight and size empty unless they differ from the main product.
6. Set **Default Form Values** so one option is preselected, then **Save changes**.
7. Publish and check on the product page that choosing each option changes the price and stock message.

### 2.5 Categories (collections)

The store's categories are the collections customers browse: Desktop Humidors, Cabinet Humidors, Travel Humidors, Cigar Boxes, Humidor Accessories, Gift Sets. Each has its own address under `/collections/`.

- Put each product in the right one; the category decides the SKU type code.
- Edit a category's description at **Products → Categories**: it is shown to search engines.
- Do not rename or delete these six or change their slugs: the menu and links depend on them.
- You may add categories. Names and slugs must be unique.

**Occasions** (**Products → Occasions**) tag products as gift ideas: Father's Day, Groomsmen, Corporate, Holiday, Anniversary, Retirement. You may add more.

### 2.6 Attributes

Use only the store's shared (global) attributes, chosen from the list on the **Attributes** tab. A custom attribute typed only on one product would not work with filters.

| Attribute | Values today (placeholders until the material list is final) |
|---|---|
| Capacity range | Up to 25, 25-50, 50-100, 100-200, 200+ cigars |
| Exterior wood | Walnut, Mahogany, Oak, Cherry, Maple, Acacia |
| Interior lining | Spanish cedar, Mahogany, Okoume |
| Humidification | Humidifier jar, Humidifier bar, Boveda packs, Electronic, None |
| Hygrometer | Analog, Digital, None |
| Finish | Matte lacquer, Gloss lacquer, Oil, Unfinished |
| Lock | None, Key lock, Combination |
| Seal | Spanish cedar lip, Felt, Magnetic, Gasket |

Add new values at **Products → Attributes**. **Visible on the product page** decides whether the attribute appears in the specification table.

### 2.7 SKU: the product code

Format: `CH-{type}-{capacity}-{wood}-{finish}`. Every product and every variation has its own.

| Part | Values |
|---|---|
| Type | `DESK` desktop, `CAB` cabinet, `TRAV` travel, `BOX` cigar box, `ACC` accessory, `GIFT` gift set |
| Capacity | Three digits, number of cigars: `050`, `300`; accessories `000` |
| Wood | 3 to 5 capital letters: `WAL`, `MAH`, `OAK`, `CHE`, `MAPLE`, `ACA`, `CED`; `NONE` if no wood |
| Finish | 3 to 5 capital letters: `MATTE`, `GLOSS`, `OIL`, `UNFIN`; `NONE` |

Examples: `CH-DESK-050-WAL-MATTE`, `CH-ACC-000-NONE-NONE`. The main product of a variable product uses `VAR` for the part that varies (`CH-DESK-050-WAL-VAR`); each variation has its own value.

If you type a SKU that breaks the format or is already used, saving shows an error and keeps the previous SKU. The rest of the product is saved. SKUs beginning `SAMPLE-` are practice data and must never be on the live site.

### 2.8 The specification table

The product page shows a table of specifications, always in both inches and centimetres and pounds and kilograms. You type inches and pounds; the site converts. It is built from:

- **Specifications** tab: **Cigar capacity** (required for every humidor, counted with 50 ring gauge cigars), **Max cigar length (in)**, **Max ring gauge**, **Interior length / width / height (in)** (fill all three or the row is hidden).
- **Shipping** tab: outside size and weight.
- **Attributes** marked visible.

### 2.9 Compliance fields (private)

On the same tab, a second group is used for customs paperwork. Customers never see it (except the Prop 65 warning).

| Field | How to fill it |
|---|---|
| **Wood species (private)** | One line per wood, including lining, veneer and trays: `Part: Genus species, Country`, for example `Exterior: Juglans nigra, United States` |
| **Country of harvest (private)** | Where the wood grew. Several countries: separate with a semicolon |
| **Contains composite wood (private)** | Tick if there is plywood, MDF or particleboard anywhere |
| **HTS code (private)** | US customs code, confirmed by the customs broker. Do not guess |
| **California Prop 65 warning** | Off by default. Tick only when the owner says so; a warning then appears under the price |

Wood species and harvest country are required for every product except accessories that have no wood.

### 2.10 Shipping class, weight and size

Choose the class on the **Shipping** tab. The names in your list should be **Humidors** (humidors, cigar boxes, gift sets), **Cabinet humidors (oversized)** and **Accessories**. The class decides the shipping charge: **a product with no class, or with a new class that has no cost, ships free**. Always set it. Do not create new classes without a developer. See [chapter 8](#8-shipping).

### 2.11 Pictures and alt text

1. In **Product image** click **Set product image**, then upload or choose a picture.
2. Add more angles in **Product gallery** with **Add product gallery images**.
3. For every picture fill **Alternative Text** (called "alt text"): one plain sentence saying what is in the picture, for people who cannot see it, for example "Walnut desktop humidor with the lid open, showing the cedar lining". In the Vietnamese admin this field is labelled "Mô tả SEO".
4. A variation can have its own picture.

Use sharp pictures; we recommend at least 1600 pixels on the long side. No cigars, tobacco or smoke.

### 2.12 Price and sale price

1. Tab **General** (or the variation): **Regular price** is the normal price.
2. **Sale price** must be lower. The shop then shows the old price crossed out.
3. To run a sale for a fixed period, click **Schedule** beside the sale price, pick start and end dates (store time), and save.
4. To end a sale early, empty **Sale price** (and click **Cancel schedule** if set), then update.

Scheduled starts and ends run on the site's scheduled tasks. The server timer that makes them punctual runs on staging but is **not installed on the live site yet**, so check on the day that the sale started and stopped.

### 2.13 Visibility

In the **Publish** box: **Visibility** (Public, Private, Password protected) controls who can open the page. **Catalog visibility** controls where it is listed: **Shop and search results**, **Shop only**, **Search results only**, **Hidden** (only reachable by its direct link). **This is a featured product** marks it for featured lists. To take a product off sale without deleting it, set it to **Draft**.

### 2.14 Edit, duplicate and delete

- **Edit:** **Products → All Products**, hover over the product, **Edit**, make the change, **Update**.
- **Duplicate:** hover and choose **Duplicate**. A draft copy opens. Give it a new name, SKU, stock and pictures before publishing.
- **Delete:** hover and choose **Trash**. It can be restored from the **Trash** view. Do not permanently delete a product that appears in orders; set it to **Draft** instead.

### 2.15 Check your product

Before publishing, confirm: name, short description, price, SKU, stock, category, shipping class, weight and size, specifications, wood species and country, main picture with alt text. A developer can run a catalogue check that lists every product with something missing.

## 3. Stock, bulk changes and product data files

### 3.1 How stock works

The store counts stock for you. When an order is paid, the quantity goes down; when an order is cancelled, it goes back up. An unpaid order placed through the checkout holds its stock for 60 minutes, after which it is cancelled and the stock freed (orders you create by hand are not, see 4.7) (this cancellation runs on scheduled tasks, see [chapter 15](#15-maintenance)).

### 3.2 Set or correct stock

1. Edit the product (or the variation).
2. Tab **Inventory**: tick **Track stock quantity for this product** (or **Manage stock?** on a variation).
3. Type the **Quantity** you actually have on hand and update.

Count the shelf before you correct a number. Quantities for one item can also be changed with **Quick Edit** in the product list.

**Receiving new stock:** count what arrived and add it to the number shown now, which may be below zero if there are backorders. For a variable product, do this on each variation under the **Variations** tab. Then tell the customers who are waiting for backordered items (3.4).

### 3.3 Low and out of stock

You get an email when stock of an item falls to the low level (2 for the whole store, unless a product sets its own **Low stock threshold**) and when it reaches zero. These alerts go to the site's administration email, and they arrive only once email delivery is set up. See the stock report in [chapter 13](#13-analytics-and-reports). **Sold individually** limits a product to one per order.

### 3.4 Backorders

At **Allow backorders?** choose:

- **Do not allow** (normal): the product shows out of stock at zero.
- **Allow, but notify customer** (recommended if you accept backorders): the product page and cart say it is on backorder before the customer buys.
- **Allow**: accepts orders without saying so. Avoid it.

For backordered items the order pages and emails tell the buyer that the item ships when back in stock, that you will email the expected date, and that they may cancel for a full refund. So you must do it: email each buyer the expected ship date and add a note on the order. No ship-time promise is shown for a backordered item.

### 3.5 Change many products at once

1. Open **Products → All Products** and filter or search.
2. Tick the products, choose **Edit** in **Bulk actions**, click **Apply**.
3. Change only the fields you need (price, sale price, stock, status, category, shipping class). Fields left at **— No change —** stay as they are.
4. Click **Update**.

There is no undo. Check the selection first, try on staging when unsure, and check two or three products afterwards.

**Bulk price changes skip variable products**, without saying so. Change their prices on each product's **Variations** tab.

**Do not bulk-edit the price of a product with a scheduled sale.** Changing the regular or sale price in bulk removes the sale's start and end dates but keeps the sale price, so the sale never ends.

### 3.6 Export products to a file

1. **Products → All Products → Export**.
2. Keep all columns, and at **Export custom meta?** tick **Yes, export all custom meta** so that specifications and compliance fields are included.
3. Click **Generate CSV**. Open it in a spreadsheet.

Keep an export before any large change. It is a record of the values at that moment. Do not import the whole file back to undo something: see the warning in 3.7.

### 3.7 Import products from a file

The starting template is [`docs/templates/products-import-template.csv`](templates/products-import-template.csv); the meaning of every column is in [`docs/catalog.md`](catalog.md), section 7.

1. Try the file on staging first.
2. Save the spreadsheet as CSV with UTF-8 encoding.
3. **Products → All Products → Import**, choose the file.
4. To change existing products, tick **Update existing products** (they are matched by SKU or ID). Leave it unticked to create only new ones.
5. Click **Continue**, check that each **Column name** is linked to the right field, then **Run the importer**.
6. Open several imported products and check them.

**Updating existing products can overwrite good data.** Keep only the **ID** or **SKU** column plus the columns you are changing, and delete the others. Never re-import an old export with its **Stock** column: it puts the old stock back. An empty **Stock** cell turns stock tracking off and, unless the file says otherwise, marks the product in stock. An empty **Shipping class** cell removes the class, so the product ships free. Other empty cells in imported columns can clear the value.

Important: the **Shipping class** column must contain exactly the names shown at **WooCommerce → Settings → Shipping → Classes**. A different spelling creates a new class with no cost, and those products ship free. The names are **Humidors**, **Cabinet humidors (oversized)** and **Accessories**; the template file and `docs/catalog.md` use these. Check any file made from an older copy of the template. The import does not check the SKU format.

### 3.8 Sample products

Practice products have titles containing "Sample" and SKUs beginning `SAMPLE-`. They exist on staging only and must never be on the live site. Staging sample products can be recreated by a developer, so deleting them there does not matter.

Before the store opens, confirm the live site has none:

1. **Products → All Products**, search `SAMPLE`.
2. If anything is listed, tick all, choose **Move to Trash** in **Bulk actions**, **Apply**, then open the **Trash** view and delete them permanently.
3. In **Media**, delete pictures marked "Sample image" that no product uses.

## 4. Orders

Orders are under **WooCommerce → Orders**. The store uses WooCommerce's newer order storage (HPOS); nothing is different for you.

### 4.1 What each status means

| Status (Vietnamese) | Meaning | What you do |
|---|---|---|
| **Pending payment** (Chờ thanh toán) | Order created, not paid | Nothing. Checkout orders are cancelled automatically after the stock hold; hand-made ones are not (4.7) |
| **Processing** (Đang xử lý) | Paid, waiting to be shipped | Pack and ship it |
| **On hold** (Tạm giữ) | Payment being checked or disputed | Do not ship. Find out why (order notes) |
| **Completed** (Đã hoàn thành) | Shipped and done | Nothing |
| **Cancelled** (Đã hủy) | Stopped; stock returned | Check nothing was charged and not refunded |
| **Refunded** (Đã hoàn lại tiền) | Fully refunded | Nothing |
| **Failed** (Thất bại) | Payment did not go through | The customer can try again; see 4.11 |
| **Draft** (Nháp) | A checkout that was never finished | Ignore |

### 4.2 From payment to delivery

1. The customer pays. The payment company tells the store, and the order becomes **Processing**. You get a "New order" email; the customer gets a confirmation (once email is set up).
2. Read the order: items, address, customer note.
3. Pick and pack at the warehouse.
4. Enter the tracking number (4.8). The customer gets the shipping email and the order becomes **Completed** by itself.
5. The customer follows the parcel with the tracking link.

Never ship because the customer's browser showed "thank you" or because someone sent you a screenshot. Ship only when the order in admin is **Processing**, and check in the Stripe or PayPal dashboard if anything looks odd.

**Before you ship a high-value order:** a manual review of orders above a set value is planned (PAY-06), but the value and the checks are not decided. Until then, ask the owner before you ship an unusually large or odd-looking order, and look at the payment's risk rating in the Stripe dashboard.

### 4.3 Find orders

- Click a status above the list to filter by status.
- Use the date filter and the customer filter, then **Filter**.
- Search with **Search orders** by order number, name, email or address.
- **Screen Options** at the top right chooses the columns and the number per page.

### 4.4 Read an order

Click the order. You see the billing and shipping details, the items with tax and shipping, the payment method and transaction ID, the customer's note, the order notes on the right, and where the sale came from (order attribution). Some box titles read oddly in the Vietnamese admin.

### 4.5 Change an order

Items can be changed only before payment. The address can be corrected until the parcel leaves.

- **Address:** click the pencil beside the address, correct it, **Update**. Confirm the new address with the customer at the email on the order. On a paid order the amount charged does not change; if the new address is outside where the store ships (8.1), ask the owner. If the customer asks after payment, also tell the warehouse before the parcel leaves.
- **Items:** can be changed only on unpaid orders (**Pending payment** or **On hold**): **Add item(s)**, or the pencil on a line, then **Recalculate**. **Recalculate** updates taxes and totals but not the shipping charge: edit the shipping line by hand.
- **Paid order that must change:** do not edit the items. Refund and make a new order, or refund the difference ([chapter 5](#5-refunds-cancellations-and-disputes)).
- **Status:** choose it in the **Status** field and **Update**. Changing status by hand can send an email to the customer and change stock, so check what you are choosing.

### 4.6 Order notes

In **Order notes**, type and click **Add note**.

- **Private note**: only staff see it. Use it to record phone calls, delay messages, decisions.
- **Public note to customer**: emailed to the customer and shown in their account. Write it in English.

The system also writes notes itself (payment, emails, shipment). Do not delete them.

### 4.7 Create an order by hand

Use this for a sale made by phone or email.

1. **WooCommerce → Orders → Add order**.
2. Choose the customer, or leave as guest and fill the billing and shipping addresses (United States only).
3. **Add item(s) → Add product(s)**, choose products and quantities.
4. **Add item(s) → Add shipping** and type the amount that the checkout would charge ([chapter 8](#8-shipping)); add a coupon if needed.
5. Click **Recalculate** and check tax and total.
6. Leave status **Pending payment** and click **Create**.
7. A hand-made order is not cancelled automatically: it stays **Pending payment** until you cancel it.
8. Send the customer the payment link: in **Order actions**, choose **Send order details to customer** and apply. They pay on the site. Alternatively copy the customer payment page link from the order.

Never take card numbers by phone, chat or email, and never type a customer's card number anywhere. Online payment is **not active yet**.

### 4.8 Ship an order: tracking number and shipping email

1. Open the order, and click the **No fulfillments** badge at the top right beside the status (or the grey badge in the order's row in the list).
2. A panel shows the items, all ticked. If only some go in this parcel, untick the others.
3. Under **Shipment Information**, keep **Tracking Number**, paste the number and click **Find info**. The carrier and tracking link are filled in. If the carrier is wrong use **Select your provider manually**; for a carrier not listed choose **Enter manually** and type its name and tracking link.
4. Leave **Fulfillment notification** on so the customer gets the email.
5. Click **Fulfill items**. The badge shows **Fulfilled** or **Partially fulfilled**.

Then, automatically:

- The customer is emailed that the order (or part of it, or the rest of it) has shipped, with carrier, number and a button.
- When every item has shipped, the order changes from **Processing** to **Completed**. The "Completed order" email is not sent in that case. An order you complete by hand without a shipment does get it.
- An **On hold** order stays on hold even if you enter a shipment. Do not ship it.
- A customer with an account sees "It has shipped." and the number under My account.

**Do not use** the bulk action **Mark as fulfilled**: it marks orders as shipped with no tracking number and tells nobody.

### 4.9 Correct or remove a shipment

Open the panel, click the shipment, choose **Edit fulfillment**, correct it and save. With notification on, the customer gets an update email. **Remove fulfillment** deletes a shipment entered by mistake; turn notification off first unless you want the customer told that it was cancelled. A completed order stays completed: set it back to **Processing** yourself if nothing was sent. If you refund the items still to be shipped, the order is not completed automatically: set it to **Completed** once the shipped items are on their way.

### 4.10 When you will ship later than promised

US rules for mail orders require a reasonable basis for the ship time you promise. If parcels will leave late:

1. Change the **Ship time** first ([chapter 8](#8-shipping)), and add an announcement bar if the delay is temporary.
2. Email each affected customer before the promised date with the new date, and say they may cancel for a full refund. If there is a second delay, the customer must agree or the order is cancelled and refunded.
3. Record on each order what you told them and when (private note).

### 4.11 Failed and unpaid orders

**Pending payment** and **Failed** orders were not paid: do not ship them. The customer can pay again from the link in their email or account. If a customer says they paid but the order shows failed or pending, look up the payment in the Stripe or PayPal dashboard by amount, time and email. If money was taken, do not re-create the order; tell a developer (the message from the payment company may not have reached the store).

### 4.12 Cancel an order

See [chapter 5](#5-refunds-cancellations-and-disputes), section 5.4.

### 4.13 Print and export orders

- **Print:** open the order and use your browser's print function. There is no packing-slip or invoice add-on installed.
- **Export:** the core order list has no CSV export. For figures, use **Analytics → Orders** and its **Download** button ([chapter 13](#13-analytics-and-reports)).

## 5. Refunds, cancellations and disputes

### 5.1 Two kinds of refund button

On the order, the **Refund** button opens the refund fields. Then there are two choices:

- **Refund $X via Stripe** (or PayPal): sends the money back to the customer. This is the normal choice.
- **Refund $X manually**: only records a refund in the store. **No money moves.** Use it only when you have already returned the money some other way, or the order was paid outside the store.

### 5.2 Full refund

1. Open the order and click **Refund**.
2. Enter the quantity for every line, and the shipping and tax amounts, so the total equals what was paid.
3. Write the reason.
4. **Restock refunded items** is ticked by default. Untick it unless the item is back on the shelf (or never left) and can be sold again.
5. Click **Refund $X via …** and confirm.
6. Check that the status is **Refunded**, the order notes show the refund and the money appears in the Stripe or PayPal dashboard. The customer receives a refund email.

### 5.3 Partial refund

Same steps, but type only the quantity or amount to return (for example one item of two, or a discount for a damaged corner). The order keeps its status and the customer is told of the partial refund. **Restock refunded items** is ticked by default here too: untick it unless the item is back on the shelf. A refund cannot be undone: check the figures before you click.

### 5.4 Cancel an order

- **Not paid:** set the status to **Cancelled** and **Update**. Stock returns automatically.
- **Paid and not shipped:** first refund in full (5.2) with the payment button, which sets **Refunded**. Do not just set **Cancelled**: that does not return any money.
- **Already shipped:** treat as a return ([chapter 14](#14-customer-service-reviews-and-returns)).

### 5.5 Disputes and chargebacks

A dispute means the customer asked their bank or PayPal to take the money back. Deadlines are short and missing one means losing.

**Card payments (Stripe):** when a dispute is opened the order changes to **On hold**, an order note asks for a response and you receive a "failed order" email. Do not ship. Open the dispute in the Stripe dashboard and answer there with: proof of delivery (carrier and tracking number), order details, emails with the customer. If you win, the order returns to its previous status; if you lose, it shows **Failed**. Stripe charges a fee for disputes.

**PayPal:** watch the PayPal account and its emails for new cases and answer them in PayPal's Resolution Centre. Do not rely on the order in the store to tell you. If PayPal reverses a payment the store marks the order **Cancelled**.

Record what you sent and when in a private note. Do not refund an order that is under dispute without asking the owner: you could pay twice.

### 5.6 Refund did not arrive

Banks can take several business days. Check the order notes and the payment dashboard. If the dashboard shows no refund, the manual button was used. The store already counts that amount as refunded, so it will not let you refund it again: after confirming with the owner that the money was not already returned, refund it in the Stripe or PayPal dashboard and note it on the order.

## 6. Customers and privacy

### 6.1 Accounts and guests

Customers can buy without an account (guest), or tick a box at checkout to create one; the account email carries a link to set the password. There is no separate sign-up page. An account lets the customer see orders and saved addresses at **My account**.

### 6.2 Find a customer

- **WooCommerce → Customers** lists everyone who has ordered, with order count, total spend and last activity. You can search and download the list.
- **Users → All Users** lists accounts. A shop manager can edit customer accounts only.
- To find a guest's orders, search their email in **WooCommerce → Orders**.

### 6.3 Change an address or help with an account

For an existing order, change the address on the order (4.5). For future orders the customer changes it in **My account → Addresses**. You may edit a customer account under **Users**, but first make sure you are really talking to that customer (reply to the email on the account). Never ask for or set a password on their behalf by chat or phone; they use **Lost your password?** (works once email delivery is set up).

### 6.4 Personal data requests

A customer may ask for a copy of their data or ask you to delete it.

1. Reply that you received the request, and confirm it comes from the account's own email address.
2. Ask an administrator. Only administrators can use **Tools → Export Personal Data** and **Tools → Erase Personal Data**, which email the customer to confirm and then export or erase account and order data (this needs working email, which is **not active yet**).
3. Accounting and tax records may have to be kept; the owner decides what is erased.
4. The email signup list and the payment companies are separate. A developer removes an address from the signup list; data held by Stripe and PayPal is handled with them.

Note the date of each request and when it was finished.

### 6.5 Email signups

People who leave their email on the coming-soon page or the footer form are stored at **WooCommerce → Signups**.

1. Open the page to see the count and the latest addresses.
2. **Download CSV** gets the whole list for the email platform (not chosen yet).

This is personal data: upload it only into the email platform, never share it, and delete the file afterwards. Duplicates are not stored twice. You cannot delete single entries from this screen; ask a developer.

### 6.6 Keeping customer data safe

Do not copy customer data into chats, personal email or public places. Export only what you need and delete the file when finished. If you think an account or data was exposed, tell the owner at once.

## 7. Payments

**Not active yet:** neither Stripe nor PayPal is connected. The store cannot take real money. Everything below applies once the owner connects them.

### 7.1 The two providers

- **Stripe** handles card payments and the wallets (Apple Pay, Google Pay, Link).
- **PayPal** handles PayPal payments (and Venmo and Pay Later where enabled).

Their settings are under **Payments** in the menu, or **WooCommerce → Settings → Payments**. These screens are in English.

### 7.2 Where the truth is

The money is recorded at Stripe and PayPal. The store learns of a payment from a message they send to the site (a "webhook"), not from the customer's browser. So the order status is the normal guide, and the provider's dashboard is the final proof. If they disagree, trust the dashboard and tell a developer.

### 7.3 Test mode and live mode

**Test mode** (Stripe) and **sandbox** (PayPal) use play money, for trying the checkout. **Live** takes real money. Test on staging only; live keys never go on staging. Do not switch modes yourself: on the live site it would stop real payments or take test ones.

### 7.4 Payouts and fees

Payouts to the company's bank, fees and reserves are shown in the Stripe and PayPal dashboards, not in WordPress. The owner holds those accounts.

### 7.5 What you may and may not change

| You may | Do not, without the owner |
|---|---|
| Look at settings and order payment details | Connect, disconnect or reconnect an account |
| Refund orders ([chapter 5](#5-refunds-cancellations-and-disputes)) | Turn a payment method on or off |
| | Change test or live mode, capture settings, statement descriptor or fraud rules |

**Keys and passwords:** enter nothing but through the provider's own connect screen, and only the owner does it on the live site. Never copy a key into a note, an email, a chat or a document, and never send one to a developer.

### 7.6 Payment problems

Customer cannot pay: ask for the time, the amount, the browser or phone and the exact error message (never the card number). Check the order's notes and the dashboard. Ask them to try another card or method. If several customers fail, tell the owner and a developer at once, and consider an announcement bar.

## 8. Shipping

### 8.1 Where we ship

The store ships to the **contiguous United States** (the 48 mainland states and Washington, D.C.) only. There is no international shipping. Addresses in Alaska, Hawaii and US territories are accepted by the form but get no shipping method, so those customers cannot order. Military (APO/FPO) addresses are not served either.

### 8.2 Zones, methods and classes

Under **WooCommerce → Settings → Shipping**:

- **Zones:** "Contiguous US" (one **Flat rate** method) and "Alaska, Hawaii and US territories" (no method, on purpose).
- **Classes:** Humidors, Cabinet humidors (oversized), Accessories.

The flat rate is charged once per order, at the most expensive class in the cart. Humidors and cabinet humidors currently cost nothing to ship (shipping is included in the price); accessories carry a flat fee. The fee is a placeholder until the owner sets the final price; see the current figure in the Flat rate settings. An order with a humidor and an accessory pays the accessory fee once.

A product with no shipping class ships free.

### 8.3 Changing rates and free shipping

The zones and the Flat rate costs are put back by the program at every release, so do not change them in admin: ask a developer, after the owner decides the price.

A **Free shipping** method with a minimum amount, or one that needs a coupon, is not set up. It can be added inside the zone (**Add shipping method**) and survives releases, but that is a pricing decision for the owner. Switch your profile to English before adding it, and set its title in English.

### 8.4 The ship time

The store promises how many business days pass between an order and hand-off to the carrier, for items in stock. It appears on product pages, under each item in the cart and checkout, on the order confirmation page, in order emails and on the homepage and FAQ.

1. **WooCommerce → Settings → Shipping → Shipping settings**, scroll to **Ship time**.
2. Set **Ships in at least** and **Ships in at most** (business days, 1 to 60). The same number in both shows a single figure.
3. **Save changes**. All messages change at once.

Keep it true. If parcels will leave later, change it first (see 4.10).

### 8.5 Package weight and size

Fill weight in pounds and size in inches on every product ([chapter 2](#2-products)). Current charges do not depend on them, but the specification table and the warehouse do.

### 8.6 Tracking and delivery problems

Enter tracking numbers as in 4.8. The customer follows the parcel on the carrier's site. For a parcel that is lost or damaged, collect photos and the tracking number, open a claim with the carrier and follow [chapter 14](#14-customer-service-reviews-and-returns).

### 8.7 Warehouse hand-off

How orders reach the warehouse (a list, a portal or a logistics company) is **not decided yet**. Until then the manager sends the order details to the warehouse and pastes back the tracking number.

## 9. Sales tax

This chapter says where things are. It is not tax advice; tax questions go to the owner and the accountant.

### 9.1 How tax is set up

Prices you type and show **do not include tax**. Tax is added at checkout from the shipping address, on goods, and on shipping where the state taxes it, and listed separately. The rates come from **Stripe Tax** (a service connected to the Stripe account).

**Not active yet:** Stripe Tax is not connected, so checkout charges no tax at all. The owner connects it and registers in the states where tax must be collected before the store opens.

### 9.2 Seeing tax

- On an order: the tax lines appear under the items and in the totals.
- Over a period: **Analytics → Taxes** (by tax rate, with download).
- Returns are filed from the Stripe Tax dashboard or by the accountant.

### 9.3 Product tax settings

Keep **Tax status** as **Taxable** on products. Stripe Tax may need a tax code per product; where that field appears is **to confirm on staging** once Stripe Tax is connected. Do not change tax settings or add tax rates by hand. If a customer says the tax is wrong, record the address and order number and pass them to the owner.

## 10. Coupons and promotions

### 10.1 Sale price or coupon

A **sale price** (2.12) lowers the price for everyone and shows it crossed out. A **coupon** is a code that customers type in the cart or checkout.

### 10.2 Create a coupon

1. **Marketing → Coupons → Add new coupon**.
2. Type the **Coupon code** (short, easy to type) and, if you like, a description.
3. **General** tab: **Discount type** (**Percentage discount**, **Fixed cart discount** or **Fixed product discount**), **Coupon amount** and **Coupon expiry date**.
4. **Usage restriction**: **Minimum spend**, **Maximum spend**, **Individual use only** (cannot be combined with other coupons), **Exclude sale items**, products or categories to include or exclude, **Allowed emails**.
5. **Usage limits**: **Usage limit per coupon**, **Usage limit per user**, limit to a number of items.
6. **Publish**.

**Coupons stack on sales.** A coupon is worked out on the current price, so it comes on top of a sale price, and several coupons add up (each is worked out on the price before coupons). To prevent this, tick **Exclude sale items** and **Individual use only**. Test it in the cart before you announce it.

**Allow free shipping** only works with a Free shipping method that requires a coupon, which is not set up (8.3).

### 10.3 End or change a coupon

Change its expiry date, or move it to **Trash** to stop it at once. Past orders keep their discount.

### 10.4 Plan a promotion

1. Decide dates (store time), discount and products, and check the margin with the owner.
2. Create the coupon or schedule the sale prices. If both run at once they stack unless the coupon excludes sale items (10.2).
3. Add an [announcement bar](#12-website-content) with the same dates.
4. Check the price on the site and the discount in the cart on the first day, and that it ended on the last.

### 10.5 What the store cannot do

There is no "buy one get one", automatic gift, loyalty points or gift card feature installed. Gift ideas can be shown with the **Gift Sets** category and **Occasions**. Ask a developer before promising anything else.

## 11. Emails

**Not active yet:** the mail service is not set up, so the site does not reliably deliver any email. Do not count on customers or staff receiving messages until a developer confirms delivery works.

### 11.1 Emails customers get

| Email | When |
|---|---|
| Order on hold | Payment is being checked |
| Processing order | Payment received; includes "What happens next" |
| Shipped, shipment updated, shipment removed | You add, change or remove a shipment with notification on |
| Completed order | You complete an order by hand with no shipment |
| Refunded and partially refunded order | A refund is made |
| Cancelled order, failed order | The order is cancelled or payment fails |
| Customer note | You add a note to the customer |
| Order details | You send it from **Order actions** |
| New account, reset password | Account created, password requested |

### 11.2 Emails staff get

**New order**, **Cancelled order** and **Failed order** (also used when a card dispute opens) go to the site's administration email address. So do low-stock, out-of-stock and backorder alerts. The address and these notices are put back at every release: to change who receives them, ask a developer. Contact-form messages go to the address set at **WooCommerce → Contact form**.

### 11.3 Why customer emails are in English

The store's language is English for every customer. Your Vietnamese admin language does not change that, even when you trigger the email. The staff "New order" notice is the exception: it is written in your language when your status change sends it.

### 11.4 View and reword an email

1. **WooCommerce → Settings → Emails**, click the email.
2. Use the preview on the screen and **Send a test email** to yourself.
3. You may change **Subject**, **Email heading** and **Additional content** (in English). For the shipping email, your subject or heading replaces the store's wording for every order.

Sender, footer, colours, logo and on/off switches are put back at each release.

### 11.5 An email did not arrive

1. Check the address on the order for typos.
2. Ask the customer to check the spam folder.
3. Check the order notes: was the email sent at all (was the notification on, did the status change)?
4. Send it again: **Order actions → Send order details to customer** (or edit the shipment to resend the shipping notice).
5. If it still fails, or several people report it, tell a developer. Delivery logs are in the mail plugin, which only an administrator sees.

While email is not working, send important information from the support mailbox yourself and record it in a note.

## 12. Website content

Everything customers read is in English. Switch your profile to English before you create or edit pages, patterns or templates (1.4).

### 12.1 Pages

The store has these pages under **Pages**: Home, Journal, Our Craft (About), Contact, FAQ, Shipping Policy, Returns & Refunds, Warranty, Privacy Policy, Terms of Service, Accessibility Statement, and the shop, cart, checkout and account pages.

- The information and policy pages start as **drafts** with placeholder text. Replace every part, delete the notice that begins "DRAFT", and publish only after the owner approves the wording.
- Do not change the address (slug) of these pages or delete them: menus and links expect them, and a release may create a new draft where one is missing.
- **Home** and **Journal** only hold the address; text typed in them is not shown.
- Do not edit the shop, cart, checkout or account pages.

### 12.2 Edit a page

1. **Pages → All Pages**, open the page.
2. Edit the text. Press Enter for a new paragraph; click **+** to add a block (**Heading**, **Image**, **List**, **Buttons**).
3. **Preview**, then **Publish** (a new page) or **Save** (a published page).
4. Mistake? Use **Revisions** in the sidebar to return to an earlier version.

Store blocks you may meet: **Contact form** and **Signup form**. Saved layouts ("patterns") can be inserted from the **+** panel; insert them only with your profile in English.

### 12.3 Journal posts

1. **Posts → Add Post**.
2. Title, text, pictures; set the **featured image** and write the **excerpt** (the short summary used by search engines).
3. **Publish**, or schedule by choosing a later date in **Publish**.

Comments are closed by default.

### 12.4 Menu, header, footer and design

The main menu, logo, icon, colours, fonts, homepage pictures, header and footer are part of the site's design. A shop manager cannot open the Site Editor, and menus are restored from code. Ask a developer for changes.

For administrators: saving a template or template part in the Site Editor makes a copy that hides later design updates until it is reset (**⋮ → Reset**). This includes the coming-soon page.

The homepage pictures are computer-made samples until real photography exists. To replace them, send the photos (ideally at least 1600 pixels wide) with one line describing each. To change the logo, send the artwork file, preferably SVG, AI or PDF.

### 12.5 Colours and readability

Text must stay readable. On light backgrounds use dark text (Ink, Stone or Cedar); on the dark Forest background use light text (Ash, Mist or Gold). Never gold on light, or cedar on Forest. For a dark section choose the **Forest** style on the group.

### 12.6 Pictures and files (media library)

**Media → Library** holds every upload. You can upload from there. Give each picture alt text (2.11). Deleting a file removes it everywhere it is used and cannot be undone, so check first. No pictures with cigars, tobacco or smoke.

### 12.7 Announcement bar

A single line at the top of every page.

1. **WooCommerce → Announcement bar**.
2. Tick **Enabled**, type the text in English (up to 160 characters) and, if you want, a link such as `/collections/gift-sets/`.
3. Optionally set **Start** and **End** (store time). Empty means shown until you switch it off.
4. **Save announcement bar**. It is live at once.

### 12.8 Contact form

**WooCommerce → Contact form** sets the recipient address and the subject prefix. To place the form on a page, add the **Contact form** block. Messages arrive by email with the visitor's address as reply-to; nothing is kept on the website, so an email that is not delivered is a lost message. Email delivery is **not active yet**: do not publish the Contact page or rely on the form until a developer confirms that messages arrive.

### 12.9 Search engines (SEO)

Titles and descriptions are filled from templates: a product uses its short description, a category its description. So write good ones.

To word one page or product differently, use the **SEO** box under the editor (tab **Titles settings**). Do not tick "noindex" options unless you want to hide the page from Google. While the store is coming soon, search engines see only the launch page.

### 12.10 Cookie notice

The cookie consent tool (Complianz) is installed but its set-up is **to confirm on staging**; its screens are English and for administrators. Do not change it. Report a missing or broken cookie notice to a developer.

## 13. Analytics and reports

### 13.1 The reports

| Where | Shows |
|---|---|
| **Analytics → Overview** | Key figures and charts |
| **Analytics → Products** / **Variations** / **Categories** | What sells |
| **Analytics → Revenue** | Gross sales, refunds (returns), coupons, taxes, shipping, net sales |
| **Analytics → Orders** | Every order in the period |
| **Analytics → Coupons** / **Taxes** | Discounts given, tax collected |
| **Analytics → Stock** | Quantity and status of every product |
| **WooCommerce → Customers** | Customers and their spending |

### 13.2 Choose a period

Use the date range at the top, for example "Month to date", and compare with the previous period or year. Dates follow store time. Figures can lag a few minutes or more behind new orders.

### 13.3 Download a report

Click **Download** above the table to get a CSV file for a spreadsheet or the accountant. It may contain customer data: handle it as in 6.6.

### 13.4 Stock report

**Analytics → Stock** filters for low stock and out of stock. Look at it weekly and plan production and shipping from Vietnam early.

### 13.5 Where sales come from

Each order records its origin (for example a search, a social link or a direct visit) on the order page and in the reports, when the visitor's browser allows it.

### 13.6 Google Analytics

The Google Analytics add-on is installed but **not active yet** (no property is set up). When it is, visitor numbers and behaviour are seen in Google Analytics, with sales figures taken from WooCommerce as the reference. The two will not match exactly, because some visitors refuse tracking.

## 14. Customer service, reviews and returns

### 14.1 Where messages arrive

Customers write through the contact form (to the address at **WooCommerce → Contact form**), reply to order emails, or call the number shown in the site footer. The contact form tells them you reply within one business day, so do. Business days and hours are US ones.

### 14.2 Answering well

1. Find the order (order number or email).
2. Check the status, notes and shipment.
3. Reply in English, plainly, with what will happen and by when.
4. Add a private note to the order.

Verify who is asking before giving order details or changing an address: reply only to the email on the order. Never ask for card numbers or passwords.

### 14.3 Product reviews

Only customers who bought the product can review it, with a star rating, and every new review waits for approval.

1. **Products → Reviews** (reviews are not listed under **Comments**).
2. **Approve** honest reviews, good and bad. Mark advertising as **Spam** and remove abuse.
3. **Reply** to reviews, especially complaints.

Do not remove a review because it is negative, do not write your own, and do not offer anything in exchange for a good one.

### 14.4 Returns and exchanges

**Not decided yet:** the return window, condition of returned goods, who pays return shipping, how fast refunds are made, exchanges and the warranty period are not set. The **Returns & Refunds** and **Warranty** pages are drafts. Do not promise any of these; ask the owner. Once published, those pages are the policy.

Two promises the store already makes to buyers: a backordered item can be cancelled for a full refund, and an order that will ship later than promised can be cancelled for a full refund.

How to handle a return once the owner approves it:

1. Record the request in a private note: order number, items, reason, photos.
2. Tell the customer where to send it.
3. When it arrives, inspect it.
4. Refund as in [chapter 5](#5-refunds-cancellations-and-disputes). Restock is ticked by default: untick it unless the goods are back on the shelf and fit to sell.
5. For an exchange: refund the returned item and make a new order (4.7).

There is no self-service return button for customers.

### 14.5 Damaged or missing parcels

Ask for photos of the parcel, the packaging and the damage, and keep the packaging. Check the tracking history. Tell the owner, decide replacement or refund, and claim from the carrier. Note the outcome on the order. The time limit for reporting and when to replace or refund are not decided (SHP-15): do not promise either.

**Parcel returned to sender or undeliverable:** ask the customer to confirm the address, and ask the owner who pays to send it again (not decided). To resend, put the new tracking number on the shipment (4.9); otherwise refund (chapter 5).

## 15. Maintenance

### 15.1 WooCommerce status

**WooCommerce → Status** has: **System status** (facts about the site, useful for a developer), **Tools**, **Logs** and **Scheduled Actions**. Looking is safe. Do not run anything under **Tools** unless a developer asks; some actions delete data.

### 15.2 Scheduled actions

The store does things later: cancels unpaid orders, sends some emails, starts and ends sales. **WooCommerce → Status → Scheduled Actions** shows them. A few pending entries are normal. Many **Failed**, or old **Pending** ones past their time, means something is wrong: tell a developer.

A server timer runs these every minute on staging. It is **not installed on the live site yet**, so timed actions there can be late or not run at all.

### 15.3 Logs

**WooCommerce → Status → Logs** records errors. The store's own entries are under the source `cigarholic`; the payment add-ons have their own. Logs can contain customer details: send them only to a developer, privately.

### 15.4 Updates

Developers update WordPress, WooCommerce and the add-ons in a new release: they test on staging, then the owner approves it for the live site. **Never update from the Plugins or Updates screens**, and do not install or remove plugins. A shop manager cannot; an administrator should not.

### 15.5 Backups

Developers and the owner look after backups. Before any large change, export your products (3.6), and if something is lost or wrong, stop, do not try to repair it by hand, and tell the owner immediately, noting the time.

### 15.6 If the site is down

1. Check from another device and network.
2. Note the time and what you see.
3. Tell the owner and a developer. Always report an outage yourself; do not assume they know.

### 15.7 Accounts and access

Each person has their own account with the lowest role that does the job. When someone leaves, ask an administrator to remove their account the same day.

## 16. Checklists

### 16.1 Every day

- [ ] **Orders:** ship every **Processing** order within the ship time and enter tracking.
- [ ] Look at **On hold** and **Failed** orders.
- [ ] Check Stripe and PayPal for disputes.
- [ ] Answer customer messages (within one business day).
- [ ] Approve new reviews.
- [ ] Email buyers of backordered or delayed items.

### 16.2 Every week

- [ ] **Analytics → Stock:** low and out-of-stock items; plan restocking.
- [ ] Check the ship time and announcement bar are still true.
- [ ] Review sales and coupon use.
- [ ] Glance at **Scheduled Actions** for failures.
- [ ] Open the site as a visitor and as a customer: home, a product, the cart.

### 16.3 Every month

- [ ] Export the products as a record (3.6).
- [ ] Download sales and tax reports for the accountant.
- [ ] Count stock and correct differences.
- [ ] End old coupons; remove outdated banners and pages.
- [ ] Check who has an account and remove leavers.
- [ ] Re-read the policy pages against how you really work.

### 16.4 Launch day

The technical go-live list is in [`docs/CHECKLIST.md`](CHECKLIST.md) section 3; the owner decides. Your part:

- [ ] No `SAMPLE-` products or placeholder text on the live site.
- [ ] Every product has pictures with alt text, price, SKU, stock, specifications, compliance fields, shipping class, weight and size.
- [ ] Policy, About, Contact, FAQ and accessibility pages are published and approved.
- [ ] Ship time matches what the warehouse will do this week.
- [ ] Real card and PayPal orders placed and refunded successfully (with the owner).
- [ ] You receive the new-order, failed-payment and low-stock emails, and a contact-form message.
- [ ] You have done a product edit, an order, a refund and a tracking update on your own.
- [ ] Two-factor is set up for your account.
- [ ] The owner gives the word to leave coming soon. Then watch the first real order from start to finish.

### 16.5 Before a sale or holiday

- [ ] Stock is counted and enough.
- [ ] Coupon or sale dates set and tested.
- [ ] Announcement bar set, with the holiday shipping cut-off.
- [ ] Ship time updated if the warehouse will be busy or closed.

## 17. Troubleshooting

### 17.1 Logging in

- **Wrong password:** the site shows one general message. Check the username and caps lock. Ask an administrator to reset it while email is not working.
- **Code rejected:** make sure your phone's time is automatic; use a recovery code.
- **Only your profile opens:** set up two-factor (1.3).
- **A menu is missing:** your role does not include it (1.6).

### 17.2 Screens and language

- **Part of a screen is English:** that add-on has no Vietnamese translation (1.4).
- **Customers see Vietnamese text:** it was created while your profile was Vietnamese. Switch to English and retype it.
- **A change does not show:** reload, then try a private window. A change to colours, menu or design needs a developer.

### 17.3 Products and stock

- **SKU not saved:** wrong format or already used (2.7).
- **Product not on the shop:** check it is published, its catalog visibility, and its category.
- **"Add to cart" missing:** no price, out of stock, or a variation has no price.
- **No ship-time line:** the item is on backorder or out of stock.
- **No specification table:** no measurements or visible attributes filled.
- **Shipping free when it should not be:** the product has no class or the wrong class (8.2).

### 17.4 Orders and payments

- **Customer says they paid but order is pending or failed:** check the payment dashboard (4.11).
- **No shipping method at checkout:** the address is outside the contiguous US.
- **No tax at checkout:** expected until Stripe Tax is connected (9.1).
- **Order stays Processing after tracking:** some items are still to ship, or the shipment was not fulfilled.
- **Customer got no shipping email:** notification was off, the bulk action was used, or email delivery is not working.

### 17.5 Settings that revert

A setting that returns to its old value after a release is kept in code (1.7). Ask a developer.

### 17.6 What to tell a developer

Which site (live or staging), what you did, what you expected, what happened, the exact message, the order number or product SKU, the date and time with time zone, and your browser or phone. Send screenshots with customer details covered. Never send passwords, codes or keys.

## 18. Glossary

### 18.1 Terms in English and Vietnamese

Where WP admin has its own Vietnamese label, it is the one given.

| English | Vietnamese | Meaning |
|---|---|---|
| WP admin | Khu quản trị | The staff side of the website |
| Dashboard | Trang quản trị | The first screen after logging in |
| Administrator | Quản lý | Role with full access |
| Shop manager | Quản lý cửa hàng | Role that runs the shop |
| Customer | Khách hàng | A buyer |
| Two-factor authentication | Xác thực hai yếu tố | Password plus a code from your phone |
| Recovery code | Mã khôi phục | One-use backup login code |
| Staging | Bản thử nghiệm (staging) | Practice copy of the site |
| Live site | Website chính thức | What customers see |
| Release | Bản phát hành | A new version of the site's code |
| Provisioning | Cấu hình tự động từ mã nguồn | Settings re-applied at every release |
| Coming soon | Sắp ra mắt | Visitors see only the launch page |
| Product | Sản phẩm | |
| Simple product | Sản phẩm đơn giản | One version |
| Variable product | Sản phẩm có biến thể | Several options |
| Variation | Biến thể | One option of a variable product |
| Attribute | Thuộc tính | A property such as wood or finish |
| Category | Danh mục | A collection of products |
| Occasion | Dịp tặng | Gift tag |
| SKU | SKU | Product code |
| Specifications | Thông số kỹ thuật | Measurements table |
| Alt text | Văn bản thay thế (Mô tả SEO) | Description of a picture |
| Regular price | Giá thông thường | |
| Sale price | Giá khuyến mãi | |
| Inventory | Kiểm kê kho hàng | Stock |
| Backorder | Đặt hàng trước | Selling what is out of stock |
| Shipping class | Lớp vận chuyển | Group that sets the shipping charge |
| Shipping zone | Khu vực giao hàng | Area with its own methods |
| Flat rate | Đồng giá | One fixed charge per order |
| Free shipping | Miễn phí vận chuyển | |
| Ship time | Thời gian gửi hàng | Days until hand-off to the carrier |
| Carrier | Hãng vận chuyển | USPS, UPS, FedEx and others |
| Tracking number | Số theo dõi | |
| Fulfillment | Thực hiện đơn hàng | A shipment on an order |
| Order | Đơn hàng | |
| Pending payment | Chờ thanh toán | |
| Processing | Đang xử lý | Paid, to ship |
| On hold | Tạm giữ | |
| Completed | Đã hoàn thành | |
| Cancelled | Đã hủy | |
| Refunded | Đã hoàn lại tiền | |
| Failed | Thất bại | |
| Refund | Hoàn tiền | |
| Dispute, chargeback | Khiếu nại thanh toán | The bank takes money back |
| Payment provider | Nhà cung cấp thanh toán | Stripe, PayPal |
| Webhook | Webhook | Automatic message from a provider |
| Test mode, sandbox | Chế độ thử nghiệm | Play money |
| Payout | Khoản chuyển về ngân hàng | |
| Sales tax | Thuế bán hàng | US tax added at checkout |
| Coupon | Mã ưu đãi | Discount code |
| Announcement bar | Thanh thông báo | Line at the top of every page |
| Signup | Đăng ký email | |
| Page | Trang | |
| Post | Bài viết | Journal article |
| Block | Khối | Piece of a page |
| Pattern | Mẫu khối | Saved layout |
| Template | Mẫu trang | Design of a type of page |
| Media library | Thư viện | Uploaded files |
| Cookie notice | Thông báo cookie | |
| Scheduled action | Hành động theo lịch trình | Task run later |
| Log | Nhật ký | Error record |
| Backup | Bản sao lưu | |
| Harvest country | Quốc gia khai thác gỗ | Where the wood grew |
| HTS code | Mã HTS | US customs code |
| Prop 65 | Prop 65 | California warning law |
