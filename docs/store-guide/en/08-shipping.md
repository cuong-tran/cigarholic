# 8. Shipping

[Contents](README.md)

## 8.1 Where we ship

The store ships to the **contiguous United States** (the 48 mainland states and Washington, D.C.) only. There is no international shipping. Addresses in Alaska, Hawaii and US territories are accepted by the form but get no shipping method, so those customers cannot order. Military (APO/FPO) addresses are not served either.

## 8.2 Zones, methods and classes

Under **WooCommerce → Settings → Shipping**:

- **Zones:** "Contiguous US" (one **Flat rate** method) and "Alaska, Hawaii and US territories" (no method, on purpose).
- **Classes:** Humidors, Cabinet humidors (oversized), Accessories.

The flat rate is charged once per order, at the most expensive class in the cart. Humidors and cabinet humidors currently cost nothing to ship (shipping is included in the price); accessories carry a flat fee. The fee is a placeholder until the owner sets the final price; see the current figure in the Flat rate settings. An order with a humidor and an accessory pays the accessory fee once.

A product with no shipping class ships free.

## 8.3 Changing rates and free shipping

The zones and the Flat rate costs are put back by the program at every release, so do not change them in admin: ask a developer, after the owner decides the price.

A **Free shipping** method with a minimum amount, or one that needs a coupon, is not set up. It can be added inside the zone (**Add shipping method**) and survives releases, but that is a pricing decision for the owner. Switch your profile to English before adding it, and set its title in English.

## 8.4 The ship time

The store promises how many business days pass between an order and hand-off to the carrier, for items in stock. It appears on product pages, under each item in the cart and checkout, on the order confirmation page, in order emails and on the homepage and FAQ.

1. **WooCommerce → Settings → Shipping → Shipping settings**, scroll to **Ship time**.
2. Set **Ships in at least** and **Ships in at most** (business days, 1 to 60). The same number in both shows a single figure.
3. **Save changes**. All messages change at once.

Keep it true. If parcels will leave later, change it first (see 4.10).

## 8.5 Package weight and size

Fill weight in pounds and size in inches on every product ([chapter 2](02-products.md)). Current charges do not depend on them, but the specification table and the warehouse do.

## 8.6 Tracking and delivery problems

Enter tracking numbers as in 4.8. The customer follows the parcel on the carrier's site. For a parcel that is lost or damaged, collect photos and the tracking number, open a claim with the carrier and follow [chapter 14](14-customer-service.md).

## 8.7 Warehouse hand-off

How orders reach the warehouse (a list, a portal or a logistics company) is **not decided yet**. Until then the manager sends the order details to the warehouse and pastes back the tracking number.
