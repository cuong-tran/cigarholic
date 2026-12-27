# 7. Payments

[Contents](README.md)

**Not active yet:** neither Stripe nor PayPal is connected. The store cannot take real money. Everything below applies once the owner connects them.

## 7.1 The two providers

- **Stripe** handles card payments and the wallets (Apple Pay, Google Pay, Link).
- **PayPal** handles PayPal payments (and Venmo and Pay Later where enabled).

Their settings are under **Payments** in the menu, or **WooCommerce → Settings → Payments**. These screens are in English.

## 7.2 Where the truth is

The money is recorded at Stripe and PayPal. The store learns of a payment from a message they send to the site (a "webhook"), not from the customer's browser. So the order status is the normal guide, and the provider's dashboard is the final proof. If they disagree, trust the dashboard and tell a developer.

## 7.3 Test mode and live mode

**Test mode** (Stripe) and **sandbox** (PayPal) use play money, for trying the checkout. **Live** takes real money. Test on staging only; live keys never go on staging. Do not switch modes yourself: on the live site it would stop real payments or take test ones.

## 7.4 Payouts and fees

Payouts to the company's bank, fees and reserves are shown in the Stripe and PayPal dashboards, not in WordPress. The owner holds those accounts.

## 7.5 What you may and may not change

| You may | Do not, without the owner |
|---|---|
| Look at settings and order payment details | Connect, disconnect or reconnect an account |
| Refund orders ([chapter 5](05-refunds-and-disputes.md)) | Turn a payment method on or off |
| | Change test or live mode, capture settings, statement descriptor or fraud rules |

**Keys and passwords:** enter nothing but through the provider's own connect screen, and only the owner does it on the live site. Never copy a key into a note, an email, a chat or a document, and never send one to a developer.

## 7.6 Payment problems

Customer cannot pay: ask for the time, the amount, the browser or phone and the exact error message (never the card number). Check the order's notes and the dashboard. Ask them to try another card or method. If several customers fail, tell the owner and a developer at once, and consider an announcement bar.
