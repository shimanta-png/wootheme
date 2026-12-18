# HTML to WooCommerce conversion guide

Read this before converting an HTML template into this theme. Companion plugin: `wptheme-data-uploader` (v1.3.0+, handles products too). Requires WooCommerce and, for the wishlist, YITH WooCommerce Wishlist.

## The most important rule
Write the theme the way a WordPress developer writes it by hand. A developer must be able to open
`front-page.php` or `templates/tpl-about.php`, read it top to bottom, and see the whole page.

## Coding style
- Page-specific sections are written **inline in the page template**, in the same order as the HTML,
  each starting with a comment: `<!-- Hero Section -->`.
- Set `$page_id = get_the_ID();` once and read fields with `get_field( 'field_name', $page_id )`.
- Global fields: `get_field( 'field_name', 'option' )`. CPT fields: `get_field( 'field_name', $service->ID )`.
- Declare a section's variables directly above that section's markup.
- Image fields return an ID: `wp_get_attachment_image( $id, 'full' )`.
- Link fields return an array: `$button['url']`, `$button['title']`.
- Repeaters: `$items = get_field( ... );` then `if ( $items ) : foreach ( $items as $item ) :`.
- Escape output: `esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`.
- Create a file in `template-parts/` **only** when a section is used on two or more pages. Include it
  with its own explicit line: `get_template_part( 'template-parts/testimonials' );`

## Do NOT
- Wrap ACF or WordPress functions in custom helpers (`wpt_field()`, `wpt_image()`, `wpt_section()`, `wpt_bg()` etc.).
- Loop over an array of section names to render a page.
- Split a single-page section into its own template part.
- Build render engines, section registries or config-driven templates.

## Example
```php
<!-- About Section -->
<?php
$about_heading = get_field( 'about_heading', $page_id );
$about_image   = get_field( 'about_image', $page_id );
?>
<section class="about-section">
	<h2><?php echo esc_html( $about_heading ); ?></h2>
	<?php if ( $about_image ) echo wp_get_attachment_image( $about_image, 'full' ); ?>
</section>
```

## WooCommerce: how the theme is organised
Only the templates that need the client's markup live in `woocommerce/`. **Everything else falls back to WooCommerce's own
templates on purpose** (stock copies go out of date, and WooCommerce warns when they do). Do not copy stock templates "just in case".

| HTML page | What to edit | Notes |
|---|---|---|
| Home | `front-page.php` | Plain inline sections, ACF on the Home page (`$page_id`) |
| Shop, category, tag, search | `woocommerce/archive-product.php` | One template. Banner from Theme Options > Shop, or `cat_subtitle` / `cat_banner` on the category |
| Product card (used by all grids) | `woocommerce/content-product.php` | Keep `do_action( 'woocommerce_after_shop_loop_item' )` |
| Grid wrapper | `woocommerce/loop/loop-start.php`, `loop-end.php` | Column classes live on the card `li` |
| Product details | `woocommerce/content-single-product.php` | Gallery and summary use WooCommerce hooks; keep them |
| Cart | `woocommerce/cart/cart.php`, `cart-totals.php`, `proceed-to-checkout-button.php` | Keep every form name and hook |
| Wishlist | `woocommerce/wishlist-view.php` | YITH template, see the must-keep list in its header comment |
| Checkout, My Account (login, register, inside), Lost password, Thank you | **CSS only**: `assets/css/woocommerce.css` | Do not override these templates. Style WooCommerce's markup |
| About, Contact and other plain pages | `templates/tpl-*.php` | Same plain style as the CMS theme |

### Rules for WooCommerce templates
- Keep the HTML's look by changing **classes and wrappers**, never by removing WooCommerce hooks (`woocommerce_before_single_product_summary`,
  `woocommerce_single_product_summary`, `woocommerce_after_shop_loop_item`, `woocommerce_before_cart_table` ...) or input names
  (`quantity`, `cart[...][qty]`, `coupon_code`, `update_cart`, `add-to-cart`).
- Use WooCommerce functions directly: `wc_get_product()`, `$product->get_price_html()`, `woocommerce_template_loop_add_to_cart()`.
- `woocommerce.css` is the only place for shop styling. It replaces WooCommerce's default CSS (`woocommerce_enqueue_styles` returns an empty array),
  so it must cover: notices, buttons, forms, select2, star rating, tables (incl. mobile), checkout, thank-you, my-account, login/register,
  lost password, wishlist, pagination. Use the HTML theme's colours and fonts (CSS variables at the top).
- Cart, checkout and my-account **must be shortcode pages** (`[woocommerce_cart]`, `[woocommerce_checkout]`, `[woocommerce_my_account]`).
  WooCommerce's default block versions ignore theme template overrides. The uploader fixes this when the item has `"woo_page"`.
- Header cart count is `span.cart-count` and is refreshed by the `woocommerce_add_to_cart_fragments` filter in `inc/woocommerce.php`.

### Shop filters (Product Filter by WBW, `woo-product-filter`)
- The HTML's filter sidebar (categories, price, colour, size...) is **not built in the theme**. The plugin renders it. Keep only the sidebar column.
- `archive-product.php` has a `Shop Filters` widget area (`shop-filters`, registered in `inc/woocommerce.php`). If it has widgets the page becomes sidebar + grid (cards switch to 3 per row), otherwise full width.
- Do not hard-code filter markup or write filter JS/AJAX. The plugin needs the standard loop to stay intact: `ul.products`, `li.product`, `.woocommerce-result-count`, `.woocommerce-pagination`. Do not rename them.
- Style the plugin's output in `assets/css/woocommerce.css` (section "Shop filters") to match the HTML's sidebar look.
- After import tell the developer: create a filter in WBW > Product Filter, then add its widget (or `[wpf-filters id=1]` in a Shortcode widget) to Appearance > Widgets > Shop Filters.

### Product gallery
Left to WooCommerce and the developer's gallery plugin. Do not rebuild the gallery from the HTML: keep `do_action( 'woocommerce_before_single_product_summary' )` in `content-single-product.php`
(it prints the gallery, which gallery plugins replace via filters or `wc_get_template`). Only style the surrounding column.

### Wishlist (YITH)
Edit only `woocommerce/wishlist-view.php`. Keep (YITH's JavaScript depends on them): table classes `wishlist_table` and `wishlist_view` with the `data-pagination`, `data-per-page`, `data-page`, `data-id`, `data-token` attributes; row id `yith-wcwl-row-{id}` with `data-row-id`; link class `remove_from_wishlist`; `#bulk_add_to_cart`; input names `items[...]`; every `yith_wcwl_*` do_action / apply_filters call; the wishlist-view-footer and share template includes.
The page `/wishlist/` contains `[yith_wcwl_wishlist]`. The loop button comes from YITH settings, not from the theme.

## ACF placement
- All field groups and the `testimonial` CPT are ACF JSON in `acf-json/`. Product, `product_cat` and `product_tag` are registered by WooCommerce, so never add PHP or ACF for them.
- **One field group per page template**, **one tab per section**, in page order. `group_home` is the example.
- Same content on every page -> Theme Options (`group_global`): tabs Header, Footer, Contact, Social, **Shop** (banner shown on the shop page),
  **Product Page** (trust badges, shipping note), FAQ, Testimonials.
- Per category content -> `group_product_cat` (location rule: taxonomy `product_cat`), read with `get_field( 'cat_banner', $term )`.
- Per product extras -> `group_product` (location rule: post type `product`), read with `get_field( 'product_badge', get_the_ID() )`.
  Add a field only if the HTML shows something WooCommerce does not already provide (price, title, gallery, description, attributes, stock are native).
- Field keys are unique: `field_{group}_{name}`. Image fields return **ID**, link fields return **array**.

## Images
Every ACF image field, featured image, gallery image, category thumbnail and variation image is `@media:placeholder`.
The uploader downloads the default image once and reuses its ID. No content images in the theme or the data zip.

## Workflow
1. Read every HTML page fully, including its CSS/JS includes.
2. Show the developer the mapping (pages -> templates, sections -> tabs, Theme Options, product/category fields, CSS-only pages, menus) and wait for approval.
3. Build the theme from this base. Keep the HTML markup, classes and IDs. Assets go in `assets/`, enqueued in `inc/enqueue.php`.
4. Build `[project]-data.zip` (JSON only). The plugin is not edited per project.
5. Test on a clean WordPress with WooCommerce + YITH: import, then open home, shop, category, simple and variable product, cart (after add to cart),
   checkout, my account (logged out and in), lost password, wishlist. Check debug.log.

## Data zip format
```
data.zip
├── site.json        {"front_page": "home", "woocommerce": {"woocommerce_currency": "USD", "woocommerce_coming_soon": "no"}}
├── options.json     {"field_name": value}
├── terms.json       {"product_cat": [{"slug": "men", "name": "Men", "parent": "", "description": "", "thumbnail": "@media:placeholder", "fields": {"cat_subtitle": "..."}}]}
├── menus.json       {"primary_menu": {"name": "Header Menu", "items": [{"title": "Shop", "object": "page/shop", "children": []}]}}
└── content/*.json   one object or an array of objects
```
`site.json` > `woocommerce` sets `woocommerce_*` options on the first import only (or when Overwrite is ticked).

Pages (`woo_page` = `shop | cart | checkout | myaccount | terms | wishlist` assigns the WooCommerce / YITH page and forces the shortcode):
```json
{"type": "page", "slug": "cart", "title": "Cart", "woo_page": "cart"}
```
Products:
```json
{
  "type": "product", "slug": "denim-jacket", "title": "Denim Jacket",
  "content": "<p>Long description</p>", "excerpt": "Short description",
  "product_type": "simple", "price": "89.00", "sale_price": "69.00", "sku": "DJ-01",
  "stock_status": "instock", "stock_quantity": null, "featured": true, "virtual": false, "weight": "0.8",
  "featured_image": "@media:placeholder", "gallery": ["@media:placeholder", "@media:placeholder"],
  "terms": {"product_cat": ["men"], "product_tag": ["denim"]},
  "fields": {"product_badge": "New", "product_highlights": [{"text": "Premium denim"}]}
}
```
Variable product: `"product_type": "variable"`, `"attributes": [{"name": "Size", "options": ["S","M","L"], "variation": true, "visible": true}]`,
`"variations": [{"attributes": {"Size": "S"}, "price": "59.00", "sale_price": "", "sku": "X-S", "stock_status": "instock", "image": "@media:placeholder"}]`.
Product images always default to the placeholder, even if `featured_image` is omitted.

Tokens (whole string value): `@media:placeholder`, `@id:type/slug` (e.g. `@id:product/classic-tee`), `@term:taxonomy/slug`, `@url:type/slug`, `@url:home`.
Items are matched by `type` + `slug`. Existing items are skipped unless "Overwrite" is ticked.

## Not handled by the uploader
Orders, customers, coupons, reviews, shipping zones, payment gateways, tax settings, global `pa_*` attributes (use custom product attributes), grouped/external products.
Tell the developer when the HTML needs one of these.
