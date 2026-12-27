# 9. Sales tax

[Contents](README.md)

This chapter says where things are. It is not tax advice; tax questions go to the owner and the accountant.

## 9.1 How tax is set up

Prices you type and show **do not include tax**. Tax is added at checkout from the shipping address, on goods and on shipping, and listed separately. The rates come from **Stripe Tax** (a service connected to the Stripe account).

**Not active yet:** Stripe Tax is not connected, so checkout charges no tax at all. The owner connects it and registers in the states where tax must be collected before the store opens.

## 9.2 Seeing tax

- On an order: the tax lines appear under the items and in the totals.
- Over a period: **Analytics → Taxes** (by tax rate, with download).
- Returns are filed from the Stripe Tax dashboard or by the accountant.

## 9.3 Product tax settings

Keep **Tax status** as taxable on products. Stripe Tax may need a tax code per product; where that field appears is **to confirm on staging** once Stripe Tax is connected. Do not change tax settings or add tax rates by hand. If a customer says the tax is wrong, record the address and order number and pass them to the owner.
