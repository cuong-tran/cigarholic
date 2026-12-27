# 1. Getting started

[Contents](README.md)

## 1.1 The two copies of the store

There are two separate copies of the website. The **live site** is what customers will see. **Staging** is a practice copy with sample products, used to try things before they reach customers. What you change on one does not change the other: products, orders, pages and settings are separate. Practise on staging. Before the browser shows the staging login page it asks for a second, shared staging password; that is not your own account. Ask the owner for both addresses.

## 1.2 Log in and log out

1. Open your store's address followed by `/wp-admin`. You are taken to the login page.
2. Type your username or email address and your password, then click **Log In**. If you set up two-factor, type the six-digit code next.
3. To leave, point at your name at the top right and click **Log Out**. Always log out on a shared computer.

Never share your account. Each person has their own, so the store can tell who did what.

**Forgot your password?** Click **Lost your password?** on the login page. The reset link comes by email, and email delivery is **not active yet**, so until then ask an administrator to set a new password for you.

## 1.3 Two-factor authentication

Two-factor means the site asks for your password and then a six-digit code from your phone. It protects the store if your password is stolen.

**Current state:** the requirement is switched off while the store is being built, and will be switched on again before the store opens. Setting it up early is recommended. If your site still shows a yellow notice with a deadline, the requirement is still on there: set it up before the deadline, otherwise only your own profile opens until you do.

To set it up:

1. Install an authenticator app on your phone (for example Google Authenticator, Microsoft Authenticator, 1Password or Authy).
2. Open **Users → Profile** and go to **Two-Factor Options**.
3. At **Authenticator App**, scan the QR code with the app, type the six-digit code it shows and click **Verify**.
4. At **Recovery Codes**, generate new codes and save them in a password manager. Each code works once and gets you in if you lose your phone.
5. Click **Update Profile**, log out and log in again to check that the code is asked for.

**Lost your phone?** Use a recovery code on the code screen. If you have none, ask an administrator to switch two-factor off for your account, then set it up again.

## 1.4 Use WP admin in Vietnamese or English

The language of the admin screens is a setting of your own account. It changes nothing for other people and never changes what customers see: the shop, checkout and every customer email stay in English.

1. Open **Users → Profile**.
2. At **Language**, choose **Tiếng Việt** and click **Update Profile**.
3. To go back, choose **Site Default** or **English (United States)** and save.

**Switch to English before you create a shipping method, a page, a pattern or a template.** WordPress and WooCommerce fill in some default texts in the language of your screen and save them, so customers would see Vietnamese (for example a shipping method named "Miễn phí vận chuyển"). Afterwards check that every title customers can see is in English.

Screens with no Vietnamese translation stay English: Stripe, PayPal, Stripe Tax, Google Analytics, Complianz (cookie notice) and Redis Object Cache. Two Factor is translated only in part; FluentSMTP and SEOPress are mostly translated. Product words such as SKU, humidor, Prop 65 and HTS stay as they are.

## 1.5 The dashboard and the main menu

The left menu is where everything starts. What you see depends on your role.

| Menu | What you do there |
|---|---|
| **Dashboard** | The first screen after logging in |
| **Posts** | Journal articles |
| **Media** | Pictures and files |
| **Pages** | Pages such as About, FAQ and the policy pages |
| **Comments** | Comments and product reviews waiting for you |
| **WooCommerce** | **Home**, **Orders**, **Customers**, **Signups**, **Announcement bar**, **Contact form**, **Settings**, **Status** |
| **Products** | Products, **Categories**, **Tags**, **Occasions**, **Attributes**, **Reviews** |
| **Payments** | Payment providers |
| **Analytics** | Sales and stock reports |
| **Marketing** | **Coupons** |
| **Users** | Your profile and customer accounts |

The dark bar at the top has a link to the shop. Use it to see a change the way a customer sees it. To see the site exactly as a visitor does, open it in a private browser window: you then see the coming-soon page until the store opens.

## 1.6 Roles and what each can do

| Role (Vietnamese) | Who | Can | Cannot |
|---|---|---|---|
| **Administrator** (Quản lý) | Owner and developers | Everything, including site design, menus, plugin settings and personal-data requests | |
| **Shop manager** (Quản lý cửa hàng) | Store manager | Products, orders, refunds, coupons, reports, customer accounts, pages, journal posts, pictures, reviews, the store's own screens (signups, announcement bar, contact form) and WooCommerce settings | Plugins, themes, updates, the Site Editor and menus, general WordPress settings, personal-data export and erase |
| **Customer** (Khách Hàng) | Shoppers with an account | Their own orders and addresses | WP admin |

Note that the Vietnamese screens call the Administrator "Quản lý" and the Shop manager "Quản lý cửa hàng". They are different roles.

A shop manager can open the WooCommerce settings, including payments. Being able to open a screen does not mean you should change it: see 1.7.

## 1.7 What you should not change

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

## 1.8 Coming soon

While **WooCommerce → Settings → Site visibility** is **Coming soon**, visitors see only the launch page with its email signup form. Logged-in staff see the whole shop. Do not switch it to **Live**: only the owner decides when the store opens, and a switch made here is undone at the next release.

## 1.9 Store time

The store runs on US Eastern Time. Vietnam is 11 hours ahead of it from March to November and 12 hours ahead the rest of the year. Dates and times in WP admin, sale start and end dates and the announcement bar use store time. The signups list is shown in UTC (Vietnam is 7 hours ahead of UTC).
