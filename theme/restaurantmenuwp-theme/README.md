# RestaurantMenuWP Theme

A bold, custom WordPress theme with a built-in restaurant menu system.  
Brand colours: Violet `#8E29FF` · Magenta `#F929FF` · Electric Blue `#292FFF`

---

## Quick Start (LocalWP / XAMPP / MAMP)

### 1. Copy the theme

```
wp-content/
  themes/
    restaurantmenuwp/   ← drop this entire folder here
      style.css
      functions.php
      index.php
      header.php
      footer.php
      templates/
        menu-page.php
      template-parts/
        menu-item.php
      assets/
        css/
          components.css
          menu.css
          admin.css
        js/
          main.js
      inc/
        sample-data.php
```

### 2. Activate the theme

WordPress Admin → Appearance → Themes → **RestaurantMenuWP** → Activate

> The activation hook flushes rewrite rules and registers the `rmwp_item` post type automatically.

### 3. Seed demo data (optional but recommended)

If you have WP-CLI installed:

```bash
wp eval-file wp-content/themes/restaurantmenuwp/inc/sample-data.php
```

This creates 4 sections (Starters, Mains, Desserts, Drinks) with 13 dishes.

### 4. Create the Menu page

1. WordPress Admin → Pages → Add New
2. Title: `Our Menu` (or anything you like)
3. In the right sidebar → **Page Attributes** → **Template** → select **Restaurant Menu Page**
4. Publish

### 5. Add to navigation

Appearance → Menus → add your new Menu page to the Primary menu.

---

## Adding Menu Items Manually

1. Admin → **Restaurant Menu** → **Add New Dish**
2. Fill in the title (dish name) and content/excerpt (description)
3. Set a **Featured Image** for the dish photo
4. In the **Dish Details** sidebar panel, fill in:
   - **Price** — e.g. `$12.50`
   - **Badge** — e.g. `New`, `Spicy`, `Vegan`, `Chef's Pick`
   - **Calories** — integer
   - **Allergens** — comma-separated, e.g. `Gluten, Dairy`
   - **Sort Order** — lower numbers appear first
   - **Featured item** — checkbox; adds an accent border + top gradient bar
5. In the **Menu Sections** panel, tick the section this dish belongs to
6. Publish

---

## File Map

| File | Purpose |
|------|---------|
| `style.css` | Theme declaration + CSS custom properties (brand tokens) |
| `functions.php` | Theme setup, enqueues, CPT, taxonomy, meta box, helpers |
| `index.php` | Fallback template |
| `header.php` | Fixed header with logo + nav + hamburger |
| `footer.php` | Footer with optional nav |
| `templates/menu-page.php` | Full restaurant menu page template |
| `template-parts/menu-item.php` | Single dish card partial |
| `assets/css/components.css` | Header, nav, footer, hamburger styles |
| `assets/css/menu.css` | Hero, sticky tabs, grid, item cards |
| `assets/css/admin.css` | WP admin meta box styles |
| `assets/js/main.js` | Scroll effects, hamburger, tab filtering, card reveal |
| `inc/sample-data.php` | WP-CLI seeder for demo content |

---

## CSS Custom Properties (Brand Tokens)

Defined in `style.css :root` — override in a child theme or `wp_add_inline_style`.

```css
--rmwp-violet:     #8E29FF   /* Primary accent */
--rmwp-magenta:    #F929FF   /* Gradient endpoint, badges */
--rmwp-blue:       #292FFF   /* Secondary accent */
--rmwp-bg:         #0a0a0f   /* Page background */
--rmwp-bg-card:    #16161f   /* Card background */
--rmwp-text:       #f0eeff   /* Primary text */
--rmwp-text-muted: #8a8aaa   /* Secondary text */
```

---

## PHP Helper Functions

```php
// Get all published menu items (optionally filtered by category slug)
$items = rmwp_get_items();
$starters = rmwp_get_items([ 'category' => 'starters' ]);

// Get all non-empty menu sections (rmwp_category terms)
$sections = rmwp_get_sections();
```

---

## Meta Fields

| Meta key | Type | Description |
|----------|------|-------------|
| `rmwp_price` | string | Dish price, e.g. `$12.50` |
| `rmwp_badge` | string | Short label, e.g. `New`, `Spicy` |
| `rmwp_calories` | integer | Calorie count |
| `rmwp_allergens` | string | Comma-separated allergen list |
| `rmwp_is_featured` | boolean (`1`/`0`) | Adds accent border + gradient bar |
| `rmwp_sort_order` | integer | Manual sort (lower = first) |

All fields are registered with `show_in_rest: true` for REST API access.

---

## What to Build Next

- [ ] `page.php` — default page template
- [ ] `single-rmwp_item.php` — individual dish detail page
- [ ] `archive-rmwp_item.php` — full menu archive
- [ ] Customizer options (accent colour, hero text)
- [ ] Featured image placeholder SVG (when no photo is uploaded)
- [ ] AJAX category filtering (no page reload)
- [ ] WooCommerce integration (online ordering)
