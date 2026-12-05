# BVR Brothers Jewellery and Works

A PHP and MySQL order management application for jewellery work. It includes order tracking, customers, workers, item and charge management, billing, profit and loss, staff access, and admin password reset.

## Requirements

- PHP with the `mysqli` extension and PHP sessions enabled
- MySQL or MariaDB
- A web server configured to serve PHP

## Local setup

1. Create a MySQL database named `orders_db`.
2. Import `database_schema.sql` into that database. This is an empty schema reconstructed from the PHP queries; it does not contain the original records and may need adjustment if your friend used a different schema version. The original database export from your friend is the best source if it is available.
3. Copy `db.local.php.example` to `db.local.php` and enter the credentials for the environment you are using. The real config file is ignored by Git.
4. Serve this directory through Apache/PHP and open `Login.php`.

## Password reset email

See [PASSWORD_RESET_SETUP.md](PASSWORD_RESET_SETUP.md) for the SMTP settings and the SQL setup for password recovery. Keep SMTP credentials out of Git.

## Deployment notes

For this InfinityFree account, `db.local.php.example` is prefilled with its host, account username, and full database name. Copy it to `db.local.php`, add the MySQL password from InfinityFree's MySQL Details page, then upload the private file with the site. Do not commit the real config file or database exports containing private records to this repository.
