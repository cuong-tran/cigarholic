# 5. Refunds, cancellations and disputes

[Contents](README.md)

## 5.1 Two kinds of refund button

On the order, the **Refund** button opens the refund fields. Then there are two choices:

- **Refund $X via Stripe** (or PayPal): sends the money back to the customer. This is the normal choice.
- **Refund $X manually**: only records a refund in the store. **No money moves.** Use it only when you have already returned the money some other way, or the order was paid outside the store.

## 5.2 Full refund

1. Open the order and click **Refund**.
2. Enter the quantity for every line, and the shipping and tax amounts, so the total equals what was paid.
3. Write the reason.
4. Tick **Restock refunded items** only if the goods are back (or never left) and can be sold again.
5. Click **Refund $X via …** and confirm.
6. Check that the status is **Refunded**, the order notes show the refund and the money appears in the Stripe or PayPal dashboard. The customer receives a refund email.

## 5.3 Partial refund

Same steps, but type only the quantity or amount to return (for example one item of two, or a discount for a damaged corner). The order keeps its status and the customer is told of the partial refund. A refund cannot be undone: check the figures before you click.

## 5.4 Cancel an order

- **Not paid:** set the status to **Cancelled** and **Update**. Stock returns automatically.
- **Paid and not shipped:** first refund in full (5.2) with the payment button, which sets **Refunded**. Do not just set **Cancelled**: that does not return any money.
- **Already shipped:** treat as a return ([chapter 14](14-customer-service.md)).

## 5.5 Disputes and chargebacks

A dispute means the customer asked their bank or PayPal to take the money back. Deadlines are short and missing one means losing.

**Card payments (Stripe):** when a dispute is opened the order changes to **On hold**, an order note asks for a response and you receive a "failed order" email. Do not ship. Open the dispute in the Stripe dashboard and answer there with: proof of delivery (carrier and tracking number), order details, emails with the customer. If you win, the order returns to its previous status; if you lose, it shows **Failed**. Stripe charges a fee for disputes.

**PayPal:** watch the PayPal account and its emails for new cases and answer them in PayPal's Resolution Centre. Do not rely on the order in the store to tell you. If PayPal reverses a payment the store marks the order **Cancelled**.

Record what you sent and when in a private note. Do not refund an order that is under dispute without asking the owner: you could pay twice.

## 5.6 Refund did not arrive

Banks can take several business days. Check the order notes and the payment dashboard. If the dashboard shows no refund, you used the manual button: refund in the dashboard or again with the payment button, after confirming with the owner that the money was not already returned.
