# RestaurantMenuWP

A beautiful, customisable restaurant menu block for WordPress.

## Installation

1. Upload the `restaurantmenuwp/` folder to `/wp-content/plugins/`
2. Activate the plugin in **Plugins → Installed Plugins**
3. Go to **Restaurant Menu → Menu Items** to add your dishes

---

## Adding Menu Items

Each menu item is a custom post with these fields:

| Field           | Meta Key             | Type    | Description                        |
|-----------------|----------------------|---------|------------------------------------|
| Name            | post title           | string  | The dish name                      |
| Description     | post content/excerpt | string  | Short description                  |
| Image           | featured image       | image   | Dish photo                         |
| Price           | `rmwp_price`         | string  | e.g. `$12.50` or `£9.00`          |
| Badge           | `rmwp_badge`         | string  | e.g. `New`, `Spicy`, `Chef's Pick` |
| Calories        | `rmwp_calories`      | integer | e.g. `450`                         |
| Featured        | `rmwp_is_featured`   | boolean | Highlights the item card           |
| Allergens       | `rmwp_allergens`     | string  | e.g. `Gluten, Dairy`              |
| Sort Order      | `rmwp_sort_order`    | integer | Manual ordering (lower = first)    |

Assign items to **Menu Categories** (e.g. Starters, Mains, Desserts) via the taxonomy panel.

---

## Gutenberg Block

1. Open the block editor on any page or post
2. Click **+** → search **Restaurant Menu**
3. Insert the block
4. Use the **sidebar panel** to configure:
   - Section title
   - Layout: Grid / List / Compact
   - Columns (1–4, grid only)
   - Toggle images, badges, calories
   - Accent colour (default `#8E29FF`)

The block is **server-side rendered** — changes to menu items appear instantly without editing the page.

---

## Shortcode

Use `[restaurant_menu]` anywhere shortcodes are supported.

### Parameters

| Parameter       | Default    | Options                  | Description                      |
|-----------------|------------|--------------------------|----------------------------------|
| `category`      | _(all)_    | category slug            | Filter by menu category          |
| `category_id`   | `0`        | integer                  | Filter by category ID            |
| `columns`       | `2`        | `1`–`4`                  | Grid columns                     |
| `layout`        | `grid`     | `grid`, `list`, `compact`| Display layout                   |
| `show_image`    | `true`     | `true`, `false`          | Show dish photos                 |
| `show_badge`    | `true`     | `true`, `false`          | Show badge labels                |
| `show_calories` | `false`    | `true`, `false`          | Show calorie count               |
| `accent_color`  | `#8E29FF`  | hex colour               | Gradient accent colour           |
| `title`         | _(none)_   | string                   | Section heading                  |

### Examples

```
[restaurant_menu]

[restaurant_menu category="starters" columns="3"]

[restaurant_menu layout="list" show_image="false" title="Today's Specials"]

[restaurant_menu layout="compact" category="drinks" accent_color="#292FFF"]
```

---

## REST API

| Endpoint                                  | Description              |
|-------------------------------------------|--------------------------|
| `GET /wp-json/rmwp/v1/menu`               | All published menu items |
| `GET /wp-json/rmwp/v1/menu?category=starters` | Filtered by category |
| `GET /wp-json/rmwp/v1/categories`         | All menu categories      |

---

## Brand Colours

| Name         | Hex       | Usage                          |
|--------------|-----------|-------------------------------|
| Violet       | `#8E29FF` | Primary accent, default block |
| Magenta      | `#F929FF` | Gradient endpoint, badges     |
| Electric Blue| `#292FFF` | Secondary accent               |

---

## File Structure

```
restaurantmenuwp/
├── restaurantmenuwp.php       ← Main plugin file
├── includes/
│   ├── post-type.php          ← Custom post type & meta
│   ├── block.php              ← Gutenberg block registration (PHP)
│   ├── shortcode.php          ← [restaurant_menu] shortcode + render fn
│   └── rest-api.php           ← REST API endpoints
├── build/
│   └── block.js               ← Gutenberg block (editor JS)
├── assets/
│   ├── css/
│   │   ├── frontend.css       ← Front-end styles
│   │   └── editor.css         ← Editor-specific overrides
│   └── js/
│       └── frontend.js        ← Scroll reveal + tab filtering
└── README.md
```
