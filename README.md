# Complete Local WordPress Development Setup (Phase 1)

A complete local WordPress development environment built on XAMPP: custom database configuration,
GeneratePress parent theme with a child theme, five plugins, five action hooks, three filter hooks
and a custom user role.

**Author:** Muhammad Arman
**Report:** [docs/report.pdf](docs/report.pdf) | **Screenshots:** [docs/screenshots](docs/screenshots) | **Demo video:** see [demo/demo-link.txt](demo/demo-link.txt)

## Environment

| Item | Value |
|---|---|
| Local server | XAMPP 8.5.13 (Apache, MySQL/MariaDB), PHP 8.5.13 |
| WordPress | 7.1.5 |
| Site URL | http://localhost/armandev |
| Editor / tools | Visual Studio Code, phpMyAdmin, Git, GitHub, Google Chrome |

## Setup guide

1. Install XAMPP and start **Apache** and **MySQL** in the Control Panel.
2. Open `http://localhost/phpmyadmin` and create the database `armandev_db` with collation `utf8mb4_unicode_ci`.
3. Create the user `arman_user` (host `localhost`, strong password). Do **not** tick "create database with same name".
   Give it **all privileges on `armandev_db` only**.
4. Download WordPress and extract it to `C:\xampp\htdocs\armandev`.
5. Open `http://localhost/armandev` and run the installer with the database details below and table prefix `arm_`.
6. Add the custom constants to `wp-config.php` (see `wp-config-sample-custom.php`).
7. Install and activate the parent theme **GeneratePress**.
8. Copy `themes/generatepress-child` to `wp-content/themes/` and activate **GeneratePress Child**
   (activate another theme first, then the child, so the custom role gets created).
9. Install and activate the five plugins listed below.
10. Optional: import `database/armandev_db.sql` instead of running the installer.

## Database configuration

| Setting | Value |
|---|---|
| Database | `armandev_db` |
| Collation / charset | `utf8mb4_unicode_ci` / `utf8mb4` |
| User | `arman_user` @ `localhost` (privileges only on `armandev_db`) |
| Table prefix | `arm_` |

`wp-config.php` custom constants: `DB_COLLATE`, `WP_DEBUG` (true), `WP_DEBUG_LOG` (true), `WP_DEBUG_DISPLAY` (false),
`DISALLOW_FILE_EDIT` (true), `WP_POST_REVISIONS` (5), `WP_MEMORY_LIMIT` ('256M').
The real `wp-config.php` is excluded through `.gitignore`.

## Theme and plugins

* Parent theme: **GeneratePress** 3.6.1
* Child theme: **GeneratePress Child** 1.0.0 (`Template: generatepress`)
* Styles: `style.css` (handle `gp-child`) and `assets/css/custom.css` (handle `arman-custom`), versioned with `filemtime()`

| Plugin | Version | Purpose |
|---|---|---|
| Query Monitor | 4.1.2 | Debugging: queries, hooks, styles, PHP errors |
| Rank Math SEO | 1.0.283 | SEO |
| WPForms Lite | 2.0.5.3 | Contact forms |
| Duplicator | 5.2.0 | Backup and migration |
| WP Super Cache | 3.1.5 | Page caching |

## Hooks (functions.php)

| # | Hook | Type | What it does |
|---|---|---|---|
| A1 | `wp_enqueue_scripts` | action | Enqueues child `style.css` and `assets/css/custom.css` |
| A2 | `after_setup_theme` | action | Theme support: custom-logo, post-thumbnails, responsive-embeds |
| A3 | `wp_head` | action | Prints `theme-color` and `developer` meta tags |
| A4 | `wp_footer` | action | Adds a dark footer bar with the project credit |
| A5 | `wp_dashboard_setup` | action | Adds the "Dev Environment Info" dashboard widget |
| F1 | `excerpt_more` (priority 99) | filter | "Continue reading" link after excerpts |
| F2 | `the_content` | filter | Shows "Reading time: X min" above single posts |
| F3 | `login_headertext` | filter | Sets the login logo link text to "Arman Dev Lab" |

`after_switch_theme` and `switch_theme` create and remove the custom role.

## Custom role: Support Agent (`support_agent`)

* Granted: `read`, `edit_posts`, `edit_pages`, `moderate_comments`, `upload_files`
* Not granted: `publish_posts`, `delete_posts`, `install_plugins`, `manage_options`, `edit_theme_options`

Test: create the user `agent_test` with the Support Agent role and log in from an Incognito window.
Plugins, Appearance and Settings are hidden, the editor shows **Submit for Review** instead of Publish,
and `/wp-admin/plugins.php` shows "Sorry, you are not allowed to access this page."

## Repository structure

```
arman-wp-local-dev-setup/
├── README.md
├── .gitignore
├── wp-config-sample-custom.php
├── database/armandev_db.sql
├── themes/generatepress-child/
├── docs/report.pdf
├── docs/screenshots/
└── demo/demo-link.txt
```

## Notes for production

* Move the custom role into a small plugin so it survives a theme change.
* Set a password for the XAMPP `root` account and never expose phpMyAdmin.
* Never commit `wp-config.php` or real passwords.
