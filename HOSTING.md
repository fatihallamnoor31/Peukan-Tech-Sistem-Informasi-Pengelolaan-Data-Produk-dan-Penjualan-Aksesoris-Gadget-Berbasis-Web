# Hosting Peukan Tech

Peukan Tech is a PHP + MySQL application (folder `sistem_penjualan/`). Netlify cannot run
PHP or MySQL, so on Netlify only the static landing page in `public/` is served. To run the
full shop online, use a host that supports PHP 8 and MySQL/MariaDB.

## Option A — Free shared hosting (InfinityFree, 000webhost, AwardSpace, etc.)

1. Create an account and a website on the host.
2. In the host's control panel, create a **MySQL database**. Write down the
   host name, database name, username and password the panel shows you.
3. Open **phpMyAdmin** for that database and import `sistem_penjualan/database.sql`.
   Shared hosts don't let you create databases from SQL, so **delete the first two lines**
   (`CREATE DATABASE ...` and `USE db_penjualan;`) before importing.
4. Edit `sistem_penjualan/koneksi.php` and replace the defaults with your database details:
   ```php
   $host = getenv('DB_HOST') ?: "sqlXXX.infinityfree.com";
   $user = getenv('DB_USER') ?: "if0_12345678";
   $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "your-db-password";
   $db   = getenv('DB_NAME') ?: "if0_12345678_penjualan";
   ```
   (Don't commit a real password to a public GitHub repo — edit the file only on the host.)
5. Upload the **contents** of `sistem_penjualan/` into the site's web root
   (usually `htdocs/` or `public_html/`) using the File Manager or FTP (e.g. FileZilla).
6. Make sure `assets/uploads/` is writable (permission 755 or 775) so sellers can upload
   product photos.
7. Open your site and log in with a demo account (password for all: `password`):
   `admin@gmail.com`, `penjual@gmail.com`, `pembeli@gmail.com`. Change these passwords
   after the first login.

## Option B — VPS or a host with environment variables (Railway, Render with Docker, etc.)

Install PHP 8 with the `mysqli` extension and MySQL/MariaDB, import `database.sql`
(you can keep the first two lines here), and set these environment variables instead of
editing `koneksi.php`: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.

## Running locally

Copy `sistem_penjualan/` into XAMPP's `htdocs/` (or Laragon's `www/`), import
`database.sql` in phpMyAdmin, and open `http://localhost/sistem_penjualan/`. The defaults
in `koneksi.php` (`root` with an empty password) work out of the box.

## Linking from Netlify

Once the PHP site is live, you can point visitors to it from the Netlify landing page
by adding a button to `public/index.html` with your PHP host's URL.
