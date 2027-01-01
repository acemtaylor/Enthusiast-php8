# Enthusiast for PHP 8

Enthusiast manages a collective of fanlistings: members, affiliates, joined and owned listings.
This is an unofficial update that runs on PHP 8.6.

| Folder | What it is |
| --- | --- |
| `collective` | Your main site, with Enthusiast itself in `collective/enthusiast/admin` |
| `fanlisting` | Starter pages for one fanlisting |

## You need

- PHP 8.3 or newer (tested on 8.3 and 8.6) with PDO MySQL, which nearly every host has
- A MySQL or MariaDB database (tested on MySQL 8.0 and MariaDB 10.11)

Using an older version already? Go to "Upgrading" instead.

## Installing

1. **Create a database** in your hosting panel, and a database user. Then **add the user to the
   database with ALL PRIVILEGES**. In cPanel this is a separate step under "MySQL Databases".
2. In `collective/enthusiast/admin`, rename `config.sample.php` to `config.php`. Open it and fill in
   the database server, user, password and database name. Use the full names your host shows, which
   often start with your account name.
3. **Upload everything inside `collective`** to the folder your site loads from.
4. Open `https://your-site/enthusiast/admin/install.php` and fill in the form. The folder paths are
   filled in for you. Check that "Root path (web)" starts with `https://` if your site uses it, and
   that all paths end with a slash.
5. Optional: open `https://your-site/enthusiast/admin/install_cats.php` and click one of the buttons
   **once** to add the standard categories. Clicking again adds them a second time.
6. **Delete `install.php` and `install_cats.php` from your server.** They do not ask for a password.
7. Log in at `https://your-site/enthusiast/admin/`.

Change the look of the site in `header.php`, `footer.php` and `style.css`.

## Adding a fanlisting

1. In the admin panel go to **Owned > Add** and fill in the form. Note the **Listing ID** it shows.
2. In `fanlisting`, rename `config.sample.php` to `config.php`. Fill in the same database details and
   set `$listing` on the last line to the Listing ID.
3. Upload the contents of `fanlisting` to the folder for that fanlisting.
4. In the admin panel, edit the listing and set its title and URL.

`addform.inc.php` is an example of a custom field on the join form. Delete it if you do not add a
field named `extra_field`.

## Upgrading

1. Back up your files and your database.
2. Replace your `admin` folder with `collective/enthusiast/admin`. Keep your own `config.php` and your
   `affiliates`, `joined` and `owned` image folders, and delete the two install files.
3. Keep your own site pages and their `config.php` files. The database does not change.

## Problems

- **"Access denied for user ... to database ..."**: the user is not added to the database, or the
  database name in `config.php` is not exact. See step 1 of Installing.
- **`Undefined constant "ENTH_PATH"`**: the page must set it before using it, as `header.php` does.
  It already points to the admin folder, so write `ENTH_PATH . 'show_joined.php'`.
- **Stats do not show**: `show_collective_stats.php` only calculates the numbers. The page has to
  print them, as `footer.php` does.
- **Images do not show**: check "Root path (absolute)", "Root path (web)" and the image folders. The
  web path must be the address of the absolute path.
- **A joined listing is missing**: it may still be pending. Edit it and mark it as approved.
- **Anything else**: look at the error log in the admin panel.

## Good to know

Passwords of members and the admin are stored as MD5 hashes, as in the original. This is weak by
today's standards, so do not reuse a password from another site.

## Credits and license

Written by Angela Sabas, with contributions by Lysianthus, and continued by Ekaterina
(https://scripts.robotess.net). They did not make this update, so please do not ask them for support
with it. Please keep the credit links.

If you need support please feel free to reach out to me at aceis [@] thequirkyfan dot com

GNU General Public License v3, see `LICENSE`. The bundled PEAR packages (PEAR, Mail, Net_SMTP,
Net_Socket, Auth_SASL) have their own licenses, stated in their files.
