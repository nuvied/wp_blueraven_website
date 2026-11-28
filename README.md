# Blue Raven WordPress Theme

A clean, modern, accessible WordPress theme built from scratch with Block Editor (`theme.json` v3) support and zero build dependencies.

## Features

- Classic PHP template hierarchy (`front-page.php`, `index.php`, `single.php`, `page.php`, `archive.php`, `search.php`, `404.php`, `comments.php`, `sidebar.php`)
- Block Editor configuration via `theme.json` (custom palette, fluid typography, wide/content layouts)
- Custom Logo, Primary & Footer navigation menus, Primary Sidebar & Footer widget areas
- Responsive layout with accessible mobile navigation menu
- Translation-ready (`blueraven` text domain) and escaped output throughout
- Automatic one-click WordPress updates directly from GitHub Releases (`nuvied/wp_blueraven_website`)

## Installation

1. Download the latest `blueraven-x.y.z.zip` from [GitHub Releases](https://github.com/nuvied/wp_blueraven_website/releases).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**, upload the zip, and activate **Blue Raven**.
3. Configure menus under **Appearance → Menus** (`Primary Navigation` and `Footer Navigation`), widgets under **Appearance → Widgets**, and your site logo under **Appearance → Customize → Site Identity**.

## Automatic Updates via GitHub Releases

Blue Raven checks `https://api.github.com/repos/nuvied/wp_blueraven_website/releases/latest` every 6 hours (or immediately when clicking **Check Again** under **Dashboard → Updates**).

To ship a new update to all WordPress sites using this theme:

1. Bump `Version:` in `style.css` and `BLUERAVEN_VERSION` in `functions.php` (e.g., `1.0.2`).
2. Commit and push to `main`.
3. Create a GitHub Release tagged `v1.0.2` and attach a `.zip` containing the theme folder (or rely on GitHub's source zipball—the updater normalizes the extracted folder name automatically).
4. Optional: if you make the repository private or hit GitHub API rate limits, define `BLUERAVEN_GITHUB_TOKEN` in `wp-config.php`.
