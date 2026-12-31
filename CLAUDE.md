# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WordPress Divi child theme for collegiate club hockey team websites. Dark-themed, designed to work with the Puck Press plugin for roster, schedule, stats, and news. Parent theme is Divi by Elegant Themes.

## Development Environment

- WordPress root: `app/public/`
- Parent Divi theme: `wp-content/themes/Divi/`
- No build tools or package manager — edits to PHP, CSS, and HTML take effect on page reload.
- Required plugin: **Puck Press** (roster, stats, scores, Instagram, game recaps).
- Recommended plugin: **Yoast SEO** (Puck Press integrates player pages into sitemap).

## Architecture

### Configuration

`config.php` contains all team-specific values (name, logo, social URLs, page slugs, CPT slugs). PHP templates read from it via the `ch_config( $key, $default )` helper defined in `functions.php`.

### PHP (`functions.php` → `inc/`)

`functions.php` is the entry point. It contains auto-generated parent theme enqueue logic between `BEGIN/END ENQUEUE PARENT ACTION` markers — **do not modify those markers or the code between them**. It loads the config and all feature modules via `require_once` calls.

| File | Purpose |
|------|---------|
| `config.php` | All team-specific settings |
| `inc/enqueue.php` | Enqueues Google Fonts, all CSS files (with `divi-style` dependency), and JS. Uses `filemtime()` for cache busting. |
| `inc/header.php` | Disables Divi's default header, renders custom dark header (top bar + sticky nav with sliding ink underline + dropdowns) via `et_before_main_content` hook. |
| `inc/hero.php` | Custom post type `ch_hero` with scheduling (start/end dates), meta boxes, and `[ch_hero]` shortcode. |
| `inc/footer.php` | Custom footer rendered via `et_after_main_content` hook. All content driven by `config.php`. |
| `inc/page-hero.php` | `[ch_page_hero]` shortcode — page title banner with breadcrumbs. |
| `inc/roster.php` | `[ch_roster]` shortcode — dynamic roster from Puck Press data with position filters. |
| `inc/scores-strip.php` | `[ch_scores]` shortcode — horizontal scores ticker. |
| `inc/quick-links.php` | `[ch_quick_links]` shortcode — configurable icon grid. |
| `inc/latest-news.php` | `[ch_latest_news]` shortcode — recent Instagram and game recap posts. |
| `inc/breadcrumbs.php` | `[ch_breadcrumbs]` shortcode. |
| `inc/loader.php` | Full-page loading screen with team logo injected via `wp_body_open`. |
| `inc/blog-post-types.php` | Includes Puck Press CPTs (from `config.php`) in Divi Blog module queries. |

All custom PHP functions use the `ch_` prefix. CSS classes use `ch-` prefix.

### CSS (`style.css` + `css/`)

`style.css` contains only the child theme header and CSS custom properties (brand colors, layout widths). All actual styles live in `css/` and are enqueued via `inc/enqueue.php` (not `@import`):

- `css/reset.css` — Divi overrides, Blog module dark theme styling
- `css/typography.css` — Fonts & headings (Barlow Condensed, Barlow)
- `css/header.css` — Header, nav, hamburger, dropdowns
- `css/hero.css` — Hero banner & buttons
- `css/page-hero.css` — Page hero with breadcrumbs
- `css/quick-links.css` — Quick links grid
- `css/cards.css` — Shared card component
- `css/scores-strip.css` — Scores ticker
- `css/roster.css` — Roster table/grid with position filters
- `css/footer.css` — Footer CTA & main footer
- `css/responsive.css` — All media queries (loaded last)

### JavaScript

- `js/mobile-nav.js` — Mobile navigation + ink underline, enqueued globally.
- `js/roster-filter.js` — Roster position filter tabs, enqueued conditionally by `[ch_roster]`.

### CSS Custom Properties (`:root` in `style.css`)

- Layout: `--content-width`, `--content-max-width`
- Team colors: `--primary`, `--primary-dark`, `--secondary`, `--on-primary`, `--on-secondary`
- Surfaces: `--bg`, `--surface`, `--surface-raised`, `--bg-drop`, `--border`
- Text: `--text`, `--text-muted`, `--text-faint`

## Key Conventions

- All team-specific values come from `config.php` — never hardcode team names, URLs, or slugs in templates.
- CSS targets Divi's `.et_pb_*` class hierarchy — inspect the live page to find correct selectors.
- Custom header/footer use Divi's `et_before_main_content` / `et_after_main_content` hooks (not template overrides).
- New CSS files must be added to the `$css_files` array in `inc/enqueue.php` to be loaded.
- `css/responsive.css` should always be enqueued last (it is — it's last in the array).
- The hero system uses WP custom post type with meta fields for scheduling — heroes auto-activate/deactivate by date.
- Puck Press CPT slugs are defined in `config.php` under `cpt_slugs` and used by blog-post-types.php and page-hero.php breadcrumbs.
- Responsive breakpoints: 980px (tablet) and 480px (phone).

## Setting Up for a New Team

1. Edit `config.php` — fill in team name, logo URL, social links, league info
2. Edit `style.css` — change `--primary`, `--primary-dark`, `--secondary` to team colors
3. Create a WordPress menu named **"Main Nav"**
4. Install and configure Puck Press with your team's data
5. Flush permalinks: **Settings → Permalinks → Save**

## Ownership and where this runs

- **Owner:** Connor Mesec. This repo on GitHub is the single source of truth. Work from a clone of `connormesec/club-hockey-theme`, not from a copy on one computer.
- **System map:** SYSTEMS.md (kept privately, not in this public repo) says which repo or AWS service owns each part of the hockey sites. Check it before changing code that talks to another service.
- **Live sites:** all client sites run on one Hostinger hosting account. See the Sites tab of the Website Clients sheet for the list.
- **Approval rule:** never change a live website, publish a release, push a tag or merge to `main` without Connor's yes. Open a pull request instead.
- **Secrets:** this repo is public. Never commit keys, passwords, tokens or `.env` files. API keys live in WordPress options on each site or in AWS, never in code.
