# 11. Emails

[Contents](README.md)

**Not active yet:** the mail service is not set up, so the site does not reliably deliver any email. Do not count on customers or staff receiving messages until a developer confirms delivery works.

## 11.1 Emails customers get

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

## 11.2 Emails staff get

**New order**, **Cancelled order** and **Failed order** (also used when a card dispute opens) go to the site's administration email address. So do low-stock, out-of-stock and backorder alerts. The address and these notices are put back at every release: to change who receives them, ask a developer. Contact-form messages go to the address set at **WooCommerce → Contact form**.

## 11.3 Why customer emails are in English

The store's language is English for every customer. Your Vietnamese admin language does not change that, even when you trigger the email. The staff "New order" notice is the exception: it is written in your language when your status change sends it.

## 11.4 View and reword an email

1. **WooCommerce → Settings → Emails**, click the email.
2. Use the preview on the screen and **Send a test email** to yourself.
3. You may change **Subject**, **Email heading** and **Additional content** (in English). For the shipping email, your subject or heading replaces the store's wording for every order.

Sender, footer, colours, logo and on/off switches are put back at each release.

## 11.5 An email did not arrive

1. Check the address on the order for typos.
2. Ask the customer to check the spam folder.
3. Check the order notes: was the email sent at all (was the notification on, did the status change)?
4. Send it again: **Order actions → Send order details to customer** (or edit the shipment to resend the shipping notice).
5. If it still fails, or several people report it, tell a developer. Delivery logs are in the mail plugin, which only an administrator sees.

While email is not working, send important information from the support mailbox yourself and record it in a note.
