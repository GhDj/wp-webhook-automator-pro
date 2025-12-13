# WP Webhook Automator Pro

Private repository for WP Webhook Automator Pro features.

## Requirements

- WP Webhook Automator (free version) must be installed and active
- Valid Freemius license

## Development Setup

```bash
# Clone the repository
git clone https://github.com/GhDj/wp-webhook-automator-pro.git

# Install dependencies
composer install

# Link to WordPress plugins directory for testing
ln -s /path/to/wp-webhook-automator-pro /path/to/wordpress/wp-content/plugins/
```

## Pro Features

### Implemented
- Remove webhook limit (unlimited)
- Extended log retention (90 days)
- Pro badge in admin menu
- Pro settings section
- Incoming webhooks endpoint (placeholder)

### Planned
- [ ] Advanced conditional logic (AND/OR groups)
- [ ] Incoming webhooks (receive external data)
- [ ] Scheduled triggers (cron-based)
- [ ] WooCommerce triggers (orders, products, customers)
- [ ] Form plugin triggers (CF7, Gravity Forms, WPForms)
- [ ] Webhook templates (Slack, Discord, Zapier)
- [ ] Bulk operations
- [ ] Import/Export webhooks

## Freemius Setup

1. Create account at [freemius.com](https://freemius.com/)
2. Add new plugin and configure pricing
3. Update `includes/class-freemius.php` with your credentials:
   - `id` - Your Freemius plugin ID
   - `public_key` - Your public key

## GitHub Secrets

Add these secrets to the repository for automated deployment:

| Secret | Description |
|--------|-------------|
| `FREEMIUS_DEV_ID` | Your Freemius developer ID |
| `FREEMIUS_PLUGIN_ID` | Your plugin ID in Freemius |
| `FREEMIUS_DEPLOY_KEY` | API key for deployments |

## Release Process

1. Update version in `wp-webhook-automator-pro.php`
2. Update CHANGELOG.md
3. Commit changes
4. Create and push tag:
   ```bash
   git tag -a v1.0.0 -m "Release version 1.0.0"
   git push origin v1.0.0
   ```
5. GitHub Actions will automatically deploy to Freemius

## File Structure

```
wp-webhook-automator-pro/
├── .github/
│   └── workflows/
│       └── release.yml          # Freemius deployment
├── includes/
│   ├── class-freemius.php       # Freemius SDK wrapper
│   └── class-plugin-pro.php     # Main pro plugin class
├── src/
│   └── Pro/                     # Pro feature classes
├── .distignore
├── .gitignore
├── composer.json
├── README.md
└── wp-webhook-automator-pro.php # Main plugin file
```

## License

GPL v2 or later (same as WordPress)
