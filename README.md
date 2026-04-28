# Lime Light Role Redirects (One-Time)

Redirects WordPress users to a role-specific URL exactly once after login. Configure a destination URL per user role from within the Lime Light Tool Box admin panel.

## Features

- **Per-Role Redirect URLs** — Set a unique redirect destination for each WordPress user role (administrator, editor, customer, wholesale, etc.)
- **One-Time Redirect** — Uses a user meta flag to redirect only on the first page load after login; subsequent navigation is unrestricted
- **All Roles Supported** — Reads all registered WordPress roles dynamically; custom roles appear automatically
- **Lime Light Tool Box Integration** — Settings page is a sub-menu under the Lime Light Tool Box parent (requires `lime-light-toolbox-core`)
- **Settings API** — Redirect URLs are stored via the WordPress Settings API; no custom database tables
- **Login Hook** — Sets a redirect flag on `wp_login`; the redirect fires on `template_redirect` before any output

## Requirements

- WordPress 5.8+
- PHP 7.4+
- `lime-light-toolbox-core` plugin (for the parent menu)

## Installation

1. Activate `lime-light-toolbox-core` first
2. Upload the `lime-light-toolbox-redirect-homepage` folder to `/wp-content/plugins/`
3. Activate via **Plugins → Installed Plugins**
4. Go to **Lime Light Tool Box → Role Redirects**

## Configuration

1. Open **Lime Light Tool Box → Role Redirects**
2. For each user role, enter the destination URL (absolute URL or relative path):
   - e.g. `/shop` for the WooCommerce shop
   - e.g. `/dashboard` for a custom account page
   - Leave blank to skip redirect for that role
3. Click **Save Changes**

## Example Configuration

| Role | Redirect URL |
|------|-------------|
| Customer | `/shop` |
| Wholesale | `/wholesale-catalogue` |
| Sales Rep | `/sales-dashboard` |
| Administrator | `/wp-admin` |

## How It Works

1. On login, `wp_login` fires and sets a `_ll_needs_redirect` user meta flag
2. On the next page load, `template_redirect` checks for the flag
3. If the flag exists, it is deleted and the user is redirected to the configured URL for their role
4. On subsequent page loads the flag is absent and no redirect occurs

## Author

Domonique Dantu
