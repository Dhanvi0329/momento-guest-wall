# Momento — Guest Memory Wall

A PHP + MySQL/MariaDB visitor photo application. Guests submit a name, mobile number, photos and public-display consent. Photos appear on a shared full-screen wall. Returning guests are matched by mobile number.

## Stack
PHP 8.1+, MySQL/MariaDB, PDO, HTML, CSS and vanilla JavaScript Fetch API.

## Features
- Guest registration and returning-guest matching by unique mobile number.
- JPG, PNG and WEBP only; 5 MB per image; maximum 10 per upload.
- Server-side MIME and image-content validation and mandatory public-display consent.
- TV wall rotates each image every 5 seconds and polls for new images every 3 seconds.
- Admin gallery and photo deletion.
- Prepared SQL statements, CSRF protection on upload, random filenames and DB transaction cleanup.


## Important URLs

| Page | Open Link |
|---|---|
| Guest Upload Page | [Open Guest Wall](http://localhost/momento-guest-wall/) |
| TV Slideshow | [Open Slideshow](http://localhost/momento-guest-wall/slideshow.php) |
| Admin Login | [Open Admin Panel](http://localhost/momento-guest-wall/admin/login.php) |


## WAMP setup
1. Extract this folder to `C:\wamp64\www\momento-guest-wall\`.
2. Start WAMP and identify which database service is running (MySQL or MariaDB).
3. Open phpMyAdmin for that service and import `database/schema.sql`.
4. Check the active database port in WAMP. `config/config.php` defaults to 3307 for common WAMP MariaDB setups; change `DB_PORT` if yours differs.
5. Configure DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS using your local server environment or config/config.php defaults.
6. Ensure `uploads/` is writable by the web server.
7. Open `http://localhost/momento-guest-wall/`. TV display: `http://localhost/momento-guest-wall/slideshow.php`.

## PHP settings
Enable `pdo_mysql`, `fileinfo`, `mbstring` and image metadata support. In the active php.ini set `file_uploads=On`, `upload_max_filesize=5M`, `post_max_size=55M`, `max_file_uploads=10`, then restart WAMP.

## Admin

Generate a secure password hash with `password_hash()` and configure it as the `ADMIN_PASSWORD_HASH` server environment variable. Open `/admin/login.php` to access the admin panel. Keep passwords and password hashes out of the public repository.
## Testing and deployment
See `TEST_PLAN.md`. Results are intentionally marked Not run until tested on the target computer. No deployed URL is claimed because this project has not been deployed.

## Limitations
Mobile number is not OTP verified. The display is shared by all consented photos. Local file storage and the basic admin login are for classroom demonstration; production needs HTTPS, rate limiting, secure admin management, retention policy and backups.
