# 17. Troubleshooting

[Contents](README.md)

## 17.1 Logging in

- **Wrong password:** the site shows one general message. Check the username and caps lock. Ask an administrator to reset it while email is not working.
- **Code rejected:** make sure your phone's time is automatic; use a recovery code.
- **Only your profile opens:** set up two-factor (1.3).
- **A menu is missing:** your role does not include it (1.6).

## 17.2 Screens and language

- **Part of a screen is English:** that add-on has no Vietnamese translation (1.4).
- **Customers see Vietnamese text:** it was created while your profile was Vietnamese. Switch to English and retype it.
- **A change does not show:** reload, then try a private window. A change to colours, menu or design needs a developer.

## 17.3 Products and stock

- **SKU not saved:** wrong format or already used (2.7).
- **Product not on the shop:** check it is published, its catalog visibility, and its category.
- **"Add to cart" missing:** no price, out of stock, or a variation has no price.
- **No ship-time line:** the item is on backorder or out of stock.
- **No specification table:** no measurements or visible attributes filled.
- **Shipping free when it should not be:** the product has no class or the wrong class (8.2).

## 17.4 Orders and payments

- **Customer says they paid but order is pending or failed:** check the payment dashboard (4.11).
- **No shipping method at checkout:** the address is outside the contiguous US.
- **No tax at checkout:** expected until Stripe Tax is connected (9.1).
- **Order stays Processing after tracking:** some items are still to ship, or the shipment was not fulfilled.
- **Customer got no shipping email:** notification was off, the bulk action was used, or email delivery is not working.

## 17.5 Settings that revert

A setting that returns to its old value after a release is kept in code (1.7). Ask a developer.

## 17.6 What to tell a developer

Which site (live or staging), what you did, what you expected, what happened, the exact message, the order number or product SKU, the date and time with time zone, and your browser or phone. Send screenshots with customer details covered. Never send passwords, codes or keys.
