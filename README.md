# LostLink — campus recovery MVP
Fresh full-stack PHP + MySQL project, based on updated FRELEAN workbook (MVP Experiment, Team Profile, User Journeys, Pains and Gains, Business and Market Needs). Not a migration of the old database.

## Local XAMPP
Extract LostLink-New into htdocs, create a new database named `lostlink_new` in phpMyAdmin and import `schema.sql`. Start Apache and MySQL. Open http://localhost/LostLink-New/. Defaults: local root with empty password. For non-default credentials set MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD in the PHP environment. Set UPLOAD_DIR to a writable directory outside the web root (important: default is two levels above project; verify it is outside htdocs before accepting real photos).

Admin bootstrap: set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters) in your shell environment and run `php create-admin.php` using your PHP CLI. No preset public passwords. Admin can create CSU accounts from Manage Accounts. Normal users register on the login screen.

## Deployment
Use Dockerfile with a PHP web service and MySQL service. Import schema.sql into an empty MySQL database, set MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD from the database service. Use target port 80. Attach persistent writable storage outside the document root at /var/www/lostlink-private, configure upload directory ownership for www-data. Run bootstrap script in service shell to create admin. Use HTTPS for camera permissions; user must explicitly open camera. Restrict access to setup files using host configuration (the application already blocks web execution of create-admin.php). Never upload secrets or old database dumps. QR generation uses external QRCode.js CDN and encodes a random tag only; CSU can look it up after sign-in.

## MVP test checklist
Register/login, record found item with finder, search without submit, view item, claim with short text or photo, duplicate warning, approve then physically release, reject, lost report with date/time and optional photo, resolve report, register belonging and look up tag, confirm CSU cannot create staff accounts, test mobile and dark mode. The workbook's targets (70% user willingness/ease/usefulness, 80% CSU efficiency agreement) are validation targets, not measured results.

This is a new implementation; existing accounts/records and unshared local modifications are not imported. PHP syntax checked; database, camera and deployment require end-to-end testing. Subscription and paid sticker sales are outside MVP. QR scanning uses a phone scanner/manual code input, not an integrated scanner.
