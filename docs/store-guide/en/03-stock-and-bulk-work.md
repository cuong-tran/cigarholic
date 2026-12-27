# 3. Stock, bulk changes and product data files

[Contents](README.md)

## 3.1 How stock works

The store counts stock for you. When an order is paid, the quantity goes down; when an order is cancelled, it goes back up. At checkout an unpaid order holds its stock for 60 minutes, after which the unpaid order is cancelled and the stock freed (this cancellation runs on scheduled tasks, see [chapter 15](15-maintenance.md)).

## 3.2 Set or correct stock

1. Edit the product (or the variation).
2. Tab **Inventory**: tick **Track stock quantity for this product** (or **Manage stock?** on a variation).
3. Type the **Quantity** you actually have on hand and update.

Count the shelf before you correct a number. Quantities for one item can also be changed with **Quick Edit** in the product list.

## 3.3 Low and out of stock

You get an email when stock of an item falls to the low level (2 for the whole store, unless a product sets its own **Low stock threshold**) and when it reaches zero. These alerts go to the site's administration email, and they arrive only once email delivery is set up. See the stock report in [chapter 13](13-analytics-and-reports.md). **Sold individually** limits a product to one per order.

## 3.4 Backorders

At **Allow backorders?** choose:

- **Do not allow** (normal): the product shows out of stock at zero.
- **Allow, but notify customer** (recommended if you accept backorders): the product page and cart say it is on backorder before the customer buys.
- **Allow**: accepts orders without saying so. Avoid it.

For backordered items the order pages and emails tell the buyer that the item ships when back in stock, that you will email the expected date, and that they may cancel for a full refund. So you must do it: email each buyer the expected ship date and add a note on the order. No ship-time promise is shown for a backordered item.

## 3.5 Change many products at once

1. Open **Products → All Products** and filter or search.
2. Tick the products, choose **Edit** in **Bulk actions**, click **Apply**.
3. Change only the fields you need (price, sale price, stock, status, category, shipping class). Fields left at **— No change —** stay as they are.
4. Click **Update**.

There is no undo. Check the selection first, try on staging when unsure, and check two or three products afterwards. Price changes apply to each variation too.

## 3.6 Export products to a file

1. **Products → All Products → Export**.
2. Keep all columns, and at **Export custom meta?** tick **Yes, export all custom meta** so that specifications and compliance fields are included.
3. Click **Generate CSV**. Open it in a spreadsheet.

Keep an export before any large change. It is a record to restore values from.

## 3.7 Import products from a file

The starting template is [`docs/templates/products-import-template.csv`](../../templates/products-import-template.csv); the meaning of every column is in [`docs/catalog.md`](../../catalog.md), section 7.

1. Try the file on staging first.
2. Save the spreadsheet as CSV with UTF-8 encoding.
3. **Products → All Products → Import**, choose the file.
4. To change existing products, tick **Update existing products** (they are matched by SKU or ID). Leave it unticked to create only new ones.
5. Click **Continue**, check that each **Column name** is linked to the right field, then **Run the importer**.
6. Open several imported products and check them.

Important: the **Shipping class** column must contain exactly the names shown at **WooCommerce → Settings → Shipping → Classes**. A different spelling creates a new class with no cost, and those products ship free. The template file uses shorter names than the store's classes: replace them. The import does not check the SKU format.

## 3.8 Sample products

Practice products have titles containing "Sample" and SKUs beginning `SAMPLE-`. They exist on staging only and must never be on the live site. Staging sample products can be recreated by a developer, so deleting them there does not matter.

Before the store opens, confirm the live site has none:

1. **Products → All Products**, search `SAMPLE`.
2. If anything is listed, tick all, choose **Move to Trash** in **Bulk actions**, **Apply**, then open the **Trash** view and delete them permanently.
3. In **Media**, delete pictures marked "Sample image" that no product uses.
