# Tasty Food: local and cPanel setup

## Local with Laragon

1. Use PHP 8.3 or newer, Composer, and MySQL or SQLite. Set the virtual host document root to this project's `public` directory.
2. Run `composer install`. Copy `.env.example` to `.env` only on a new installation. Set `APP_URL`, database credentials, mail settings, `MAIL_CONTACT_TO` for optional contact email notifications, and `APP_KEY` for that environment. Do not replace the key on an installation with existing encrypted data or sessions.
3. Back up the database, then run `php artisan migrate`. This adds missing news slugs and keeps existing article records. Never use `migrate:fresh` on project data.
4. Run `php artisan storage:link`. Check that `public/storage` points to `storage/app/public` and that existing uploaded files remain in place.
5. Run `php artisan optimize:clear`. Start Laragon and open the virtual host URL. The application's admin login is at `/admin/login`; existing administrator accounts remain valid.
6. For frontend source assets, run `npm install --ignore-scripts` and `npm run build` if Node dependencies are available. Existing public and admin pages load their CSS and JavaScript directly from `public`.

## cPanel shared hosting

1. Back up the database, `.env`, and `storage/app/public` before updating files. Keep the existing administrator accounts and uploads.
2. Upload the project outside the web document root if hosting allows it. Point the domain's document root to the project's `public` directory. `public/index.php` uses standard relative paths to `vendor/autoload.php`, `bootstrap/app.php`, and `storage/framework/maintenance.php`.
3. Use the server's environment values in `.env`: `APP_ENV=production`, `APP_DEBUG=false`, an HTTPS `APP_URL`, database settings, mail settings, and `SESSION_SECURE_COOKIE=true` when serving HTTPS. Never place `.env` in the public document root.
4. Run `composer install --no-dev --optimize-autoloader`, then `php artisan migrate --force`. Run `php artisan storage:link` if symbolic links are supported. If not, arrange a hosting supported link or mapping for `public/storage` to `storage/app/public` without deleting or copying over existing uploads.
5. Make `storage` and `bootstrap/cache` writable by the PHP user. Run `php artisan optimize:clear` and `php artisan config:cache` after setting environment values. Confirm image URLs and admin login over HTTPS.

The image library uses the `public` storage disk. Keep `APP_URL` accurate on each host so generated asset URLs resolve to that host. A web server should serve only `public` and should not expose `.env`, the database file, source code, or `storage/app/private`.
