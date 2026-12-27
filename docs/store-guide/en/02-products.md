# 2. Products

[Contents](README.md)

## 2.1 Before you add a product

Collect these first: name; short and long description; photos; price; SKU; stock quantity; category; attributes; measurements and weight; specifications; wood species and country of harvest; shipping class. Cigarholic sells humidors, cigar boxes and accessories, never cigars, tobacco or nicotine. Write "Handcrafted in Vietnam"; never write anything that suggests a product is made in the USA. Do not use pictures that show cigars, tobacco or smoke.

## 2.2 Simple or variable product

- A **simple product** has one version, one price, one stock number.
- A **variable product** has options that each have their own SKU, price and stock. In this store only two things make variations: **finish** and **size**. Everything else is plain information.
- Two sizes with different cigar capacity are two separate products, because the specification table belongs to the product.

## 2.3 Add a simple product

1. Open **Products → Add new product**.
2. Type the name (in English).
3. Write the long description in the large box and the short description in **Product short description**. The short description (about 150 characters) is also what Google shows.
4. In **Product data** choose **Simple product**.
5. Tab **General**: fill **Regular price** in US dollars, without tax.
6. Tab **Inventory**: fill the **SKU** (see 2.7), the barcode (**GTIN, UPC, EAN, or ISBN**, optional), tick stock tracking and type the **Quantity** (see [chapter 3](03-stock-and-bulk-work.md)).
7. Tab **Shipping**: weight in pounds, length, width and height in inches, and the **Shipping class** (see 2.10).
8. Tab **Attributes**: add the attributes (2.6).
9. Tab **Specifications**: fill the measurements and compliance fields (2.8, 2.9).
10. In the right column: tick the category, add occasions, set the **Product image** and **Product gallery** (2.11).
11. Click **Save draft**, then **Preview** to check the page. When it is right, click **Publish**.

## 2.4 Add a variable product

1. Start as in 2.3 and choose **Variable product** in **Product data**.
2. Tab **Attributes**: add **Finish** (or the size attribute), choose the values, tick **Visible on the product page** and **Used for variations**, then **Save attributes**.
3. Add the other attributes without **Used for variations**.
4. Tab **Variations**: click **Generate variations**, or **Add manually**.
5. Open each variation and fill its own **SKU**, **Regular price**, stock quantity and picture. Leave weight and size empty unless they differ from the main product.
6. Set **Default Form Values** so one option is preselected, then **Save changes**.
7. Publish and check on the product page that choosing each option changes the price and stock message.

## 2.5 Categories (collections)

The store's categories are the collections customers browse: Desktop Humidors, Cabinet Humidors, Travel Humidors, Cigar Boxes, Humidor Accessories, Gift Sets. Each has its own address under `/collections/`.

- Put each product in the right one; the category decides the SKU type code.
- Edit a category's description at **Products → Categories**: it is shown to search engines.
- Do not rename or delete these six or change their slugs: the menu and links depend on them.
- You may add categories. Names and slugs must be unique.

**Occasions** (**Products → Occasions**) tag products as gift ideas: Father's Day, Groomsmen, Corporate, Holiday, Anniversary, Retirement. You may add more.

## 2.6 Attributes

Use only the store's shared (global) attributes, chosen from the list on the **Attributes** tab. A custom attribute typed only on one product would not work with filters.

| Attribute | Values today (placeholders until the material list is final) |
|---|---|
| Capacity range | Up to 25, 25-50, 50-100, 100-200, 200+ cigars |
| Exterior wood | Walnut, Mahogany, Oak, Cherry, Maple, Acacia |
| Interior lining | Spanish cedar, Mahogany, Okoume |
| Humidification | Humidifier jar, Humidifier bar, Boveda packs, Electronic, None |
| Hygrometer | Analog, Digital, None |
| Finish | Matte lacquer, Gloss lacquer, Oil, Unfinished |
| Lock | None, Key lock, Combination |
| Seal | Spanish cedar lip, Felt, Magnetic, Gasket |

Add new values at **Products → Attributes**. **Visible on the product page** decides whether the attribute appears in the specification table.

## 2.7 SKU: the product code

Format: `CH-{type}-{capacity}-{wood}-{finish}`. Every product and every variation has its own.

| Part | Values |
|---|---|
| Type | `DESK` desktop, `CAB` cabinet, `TRAV` travel, `BOX` cigar box, `ACC` accessory, `GIFT` gift set |
| Capacity | Three digits, number of cigars: `050`, `300`; accessories `000` |
| Wood | 3 to 5 capital letters: `WAL`, `MAH`, `OAK`, `CHE`, `MAPLE`, `ACA`, `CED`; `NONE` if no wood |
| Finish | 3 to 5 capital letters: `MATTE`, `GLOSS`, `OIL`, `UNFIN`; `NONE` |

Examples: `CH-DESK-050-WAL-MATTE`, `CH-ACC-000-NONE-NONE`. The main product of a variable product uses `VAR` for the part that varies (`CH-DESK-050-WAL-VAR`); each variation has its own value.

If you type a SKU that breaks the format or is already used, saving shows an error and keeps the previous SKU. The rest of the product is saved. SKUs beginning `SAMPLE-` are practice data and must never be on the live site.

## 2.8 The specification table

The product page shows a table of specifications, always in both inches and centimetres and pounds and kilograms. You type inches and pounds; the site converts. It is built from:

- **Specifications** tab: **Cigar capacity** (required for every humidor, counted with 50 ring gauge cigars), **Max cigar length (in)**, **Max ring gauge**, **Interior length / width / height (in)** (fill all three or the row is hidden).
- **Shipping** tab: outside size and weight.
- **Attributes** marked visible.

## 2.9 Compliance fields (private)

On the same tab, a second group is used for customs paperwork. Customers never see it (except the Prop 65 warning).

| Field | How to fill it |
|---|---|
| **Wood species (private)** | One line per wood, including lining, veneer and trays: `Part: Genus species, Country`, for example `Exterior: Juglans nigra, United States` |
| **Country of harvest (private)** | Where the wood grew. Several countries: separate with a semicolon |
| **Contains composite wood (private)** | Tick if there is plywood, MDF or particleboard anywhere |
| **HTS code (private)** | US customs code, confirmed by the customs broker. Do not guess |
| **California Prop 65 warning** | Off by default. Tick only when the owner says so; a warning then appears under the price |

Wood species and harvest country are required for every product except accessories that have no wood.

## 2.10 Shipping class, weight and size

Choose the class on the **Shipping** tab. The names in your list should be **Humidors** (humidors, cigar boxes, gift sets), **Cabinet humidors (oversized)** and **Accessories**. The class decides the shipping charge: **a product with no class, or with a new class that has no cost, ships free**. Always set it. Do not create new classes without a developer. See [chapter 8](08-shipping.md).

## 2.11 Pictures and alt text

1. In **Product image** click **Set product image**, then upload or choose a picture.
2. Add more angles in **Product gallery** with **Add product gallery images**.
3. For every picture fill **Alternative Text** (called "alt text"): one plain sentence saying what is in the picture, for people who cannot see it, for example "Walnut desktop humidor with the lid open, showing the cedar lining". In the Vietnamese admin this field is labelled "Mô tả SEO".
4. A variation can have its own picture.

Use sharp pictures, at least 1600 pixels on the long side. No cigars, tobacco or smoke.

## 2.12 Price and sale price

1. Tab **General** (or the variation): **Regular price** is the normal price.
2. **Sale price** must be lower. The shop then shows the old price crossed out.
3. To run a sale for a fixed period, click **Schedule** beside the sale price, pick start and end dates (store time), and save.
4. To end a sale early, empty **Sale price** (and click **Cancel schedule** if set), then update.

Scheduled starts and ends run on the site's scheduled tasks. The server timer that makes them punctual is **not active yet**, so check on the day that the sale started and stopped.

## 2.13 Visibility

In the **Publish** box: **Visibility** (Public, Private, Password protected) controls who can open the page. **Catalog visibility** controls where it is listed: **Shop and search results**, **Shop only**, **Search results only**, **Hidden** (only reachable by its direct link). **This is a featured product** marks it for featured lists. To take a product off sale without deleting it, set it to **Draft**.

## 2.14 Edit, duplicate and delete

- **Edit:** **Products → All Products**, hover over the product, **Edit**, make the change, **Update**.
- **Duplicate:** hover and choose **Duplicate**. A draft copy opens. Give it a new name, SKU, stock and pictures before publishing.
- **Delete:** hover and choose **Trash**. It can be restored from the **Trash** view. Do not permanently delete a product that appears in orders; set it to **Draft** instead.

## 2.15 Check your product

Before publishing, confirm: name, short description, price, SKU, stock, category, shipping class, weight and size, specifications, wood species and country, main picture with alt text. A developer can run a catalogue check that lists every product with something missing.
