# 6. Customers and privacy

[Contents](README.md)

## 6.1 Accounts and guests

Customers can buy without an account (guest), or tick a box at checkout to create one; the password is sent by email. There is no separate sign-up page. An account lets the customer see orders and saved addresses at **My account**.

## 6.2 Find a customer

- **WooCommerce → Customers** lists everyone who has ordered, with order count, total spend and last activity. You can search and download the list.
- **Users → All Users** lists accounts. A shop manager can edit customer accounts only.
- To find a guest's orders, search their email in **WooCommerce → Orders**.

## 6.3 Change an address or help with an account

For an existing order, change the address on the order (4.5). For future orders the customer changes it in **My account → Addresses**. You may edit a customer account under **Users**, but first make sure you are really talking to that customer (reply to the email on the account). Never ask for or set a password on their behalf by chat or phone; they use **Lost your password?** (works once email delivery is set up).

## 6.4 Personal data requests

A customer may ask for a copy of their data or ask you to delete it.

1. Reply that you received the request, and confirm it comes from the account's own email address.
2. Ask an administrator. Only administrators can use **Tools → Export Personal Data** and **Tools → Erase Personal Data**, which email the customer to confirm and then export or erase account and order data (this needs working email, which is **not active yet**).
3. Accounting and tax records may have to be kept; the owner decides what is erased.
4. The email signup list and the payment companies are separate. A developer removes an address from the signup list; data held by Stripe and PayPal is handled with them.

Note the date of each request and when it was finished.

## 6.5 Email signups

People who leave their email on the coming-soon page or the footer form are stored at **WooCommerce → Signups**.

1. Open the page to see the count and the latest addresses.
2. **Download CSV** gets the whole list for the email platform (not chosen yet).

This is personal data: upload it only into the email platform, never share it, and delete the file afterwards. Duplicates are not stored twice. You cannot delete single entries from this screen; ask a developer.

## 6.6 Keeping customer data safe

Do not copy customer data into chats, personal email or public places. Export only what you need and delete the file when finished. If you think an account or data was exposed, tell the owner at once.
