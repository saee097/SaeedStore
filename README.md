# SaeedStore

A PHP and MySQL storefront with a customer account area and an administrator dashboard.

## Local setup

1. Use PHP 8.1 or newer with the `mysqli` extension and MySQL 8.0 or MariaDB 10.4 or newer.
2. Create a database and import [`database/khanstore.sql`](database/khanstore.sql).
3. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the web server environment. Local development defaults are `localhost`, `khanstore`, `root`, and an empty password.
4. Set `APP_ENV=development` while developing. The local admin password recovery utility is only available in this environment and only from localhost.
5. Serve the project root with a PHP-enabled web server and open `index.php`.

## Production deployment

- Set `APP_ENV=production` and supply database credentials through the hosting environment. Never deploy the local root account or commit real credentials.
- Create a dedicated database user with only the permissions the app needs. Use HTTPS and secure session cookie settings at the web server/PHP level.
- Keep the database dump and user-uploaded product images backed up. Review product upload handling and payment/order processing for your hosting setup before accepting real customer data or payments.
- The repository does not configure an external payment gateway, transactional email provider, or automated password recovery service. Connect and test those services before enabling the related production workflows.

## Branches

- `main`: production release line.
- `develop`: integration and ongoing development.
