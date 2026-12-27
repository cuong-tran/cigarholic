# 4. Orders

[Contents](README.md)

Orders are under **WooCommerce → Orders**. The store uses WooCommerce's newer order storage (HPOS); nothing is different for you.

## 4.1 What each status means

| Status (Vietnamese) | Meaning | What you do |
|---|---|---|
| **Pending payment** (Chờ thanh toán) | Order created, not paid | Nothing. Cancelled automatically after the stock hold |
| **Processing** (Đang xử lý) | Paid, waiting to be shipped | Pack and ship it |
| **On hold** (Tạm giữ) | Payment being checked or disputed | Do not ship. Find out why (order notes) |
| **Completed** (Đã hoàn thành) | Shipped and done | Nothing |
| **Cancelled** (Đã hủy) | Stopped; stock returned | Check nothing was charged and not refunded |
| **Refunded** (Đã hoàn lại tiền) | Fully refunded | Nothing |
| **Failed** (Thất bại) | Payment did not go through | The customer can try again; see 4.11 |
| **Draft** (Nháp) | A checkout that was never finished | Ignore |

## 4.2 From payment to delivery

1. The customer pays. The payment company tells the store, and the order becomes **Processing**. You get a "New order" email; the customer gets a confirmation (once email is set up).
2. Read the order: items, address, customer note.
3. Pick and pack at the warehouse.
4. Enter the tracking number (4.8). The customer gets the shipping email and the order becomes **Completed** by itself.
5. The customer follows the parcel with the tracking link.

Never ship because the customer's browser showed "thank you" or because someone sent you a screenshot. Ship only when the order in admin is **Processing**, and check in the Stripe or PayPal dashboard if anything looks odd.

## 4.3 Find orders

- Click a status above the list to filter by status.
- Use the date filter and the customer filter, then **Filter**.
- Search with **Search orders** by order number, name, email or address.
- **Screen Options** at the top right chooses the columns and the number per page.

## 4.4 Read an order

Click the order. You see the billing and shipping details, the items with tax and shipping, the payment method and transaction ID, the customer's note, the order notes on the right, and where the sale came from (order attribution).

## 4.5 Change an order

Edit only while it has not been paid or shipped.

- **Address:** click the pencil beside the address, correct it, **Update**. Confirm with the customer by email. Tax and shipping are not recalculated by changing the address alone; click **Recalculate** and check the total.
- **Items:** can be changed only on unpaid orders (**Pending payment** or **On hold**): **Add item(s)**, or the pencil on a line, then **Recalculate**.
- **Paid order that must change:** do not edit the items. Refund and make a new order, or refund the difference ([chapter 5](05-refunds-and-disputes.md)).
- **Status:** choose it in the **Status** field and **Update**. Changing status by hand can send an email to the customer and change stock, so check what you are choosing.

## 4.6 Order notes

In **Order notes**, type and click **Add note**.

- **Private note**: only staff see it. Use it to record phone calls, delay messages, decisions.
- **Public note to customer**: emailed to the customer and shown in their account. Write it in English.

The system also writes notes itself (payment, emails, shipment). Do not delete them.

## 4.7 Create an order by hand

Use this for a sale made by phone or email.

1. **WooCommerce → Orders → Add order**.
2. Choose the customer, or leave as guest and fill the billing and shipping addresses (United States only).
3. **Add item(s) → Add product(s)**, choose products and quantities.
4. **Add item(s) → Add shipping** and type the amount that the checkout would charge ([chapter 8](08-shipping.md)); add a coupon if needed.
5. Click **Recalculate** and check tax and total.
6. Leave status **Pending payment** and click **Create**.
7. Send the customer the payment link: in **Order actions**, choose **Send order details to customer** and apply. They pay on the site. Alternatively copy the customer payment page link from the order.

Never take card numbers by phone, chat or email, and never type a customer's card number anywhere. Online payment is **not active yet**.

## 4.8 Ship an order: tracking number and shipping email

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

## 4.9 Correct or remove a shipment

Open the panel, click the shipment, choose **Edit fulfillment**, correct it and save. With notification on, the customer gets an update email. **Remove fulfillment** deletes a shipment entered by mistake; turn notification off first unless you want the customer told that it was cancelled. A completed order stays completed: set it back to **Processing** yourself if nothing was sent. If you refund the items still to be shipped, the order is not completed automatically: set it to **Completed** once the shipped items are on their way.

## 4.10 When you will ship later than promised

US rules for mail orders require a reasonable basis for the ship time you promise. If parcels will leave late:

1. Change the **Ship time** first ([chapter 8](08-shipping.md)), and add an announcement bar if the delay is temporary.
2. Email each affected customer before the promised date with the new date, and say they may cancel for a full refund. If there is a second delay, the customer must agree or the order is cancelled and refunded.
3. Record on each order what you told them and when (private note).

## 4.11 Failed and unpaid orders

**Pending payment** and **Failed** orders were not paid: do not ship them. The customer can pay again from the link in their email or account. If a customer says they paid but the order shows failed or pending, look up the payment in the Stripe or PayPal dashboard by amount, time and email. If money was taken, do not re-create the order; tell a developer (the message from the payment company may not have reached the store).

## 4.12 Cancel an order

See [chapter 5](05-refunds-and-disputes.md), section 5.4.

## 4.13 Print and export orders

- **Print:** open the order and use your browser's print function. There is no packing-slip or invoice add-on installed.
- **Export:** the core order list has no CSV export. For figures, use **Analytics → Orders** and its **Download** button ([chapter 13](13-analytics-and-reports.md)).
