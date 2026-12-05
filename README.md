# BVR Brothers Jewellery and Works

A PHP and MySQL order management application for jewellery work. It includes order tracking, customers, workers, item and charge management, billing, profit and loss, staff access, and admin password reset.

## Requirements

- PHP with the `mysqli` extension and PHP sessions enabled
- MySQL or MariaDB
- A web server configured to serve PHP

## Local setup

1. Create a MySQL database named `orders_db`.
2. Import `database_schema.sql` into that database. This is an empty schema reconstructed from the PHP queries; it does not contain the original records and may need adjustment if your friend used a different schema version. The original database export from your friend is the best source if it is available.
3. Configure the connection in `db.php` for your local MySQL host, port, username, and password.
4. Serve this directory through Apache/PHP and open `Login.php`.

## Password reset email

See [PASSWORD_RESET_SETUP.md](PASSWORD_RESET_SETUP.md) for the SMTP settings and the SQL setup for password recovery. Keep SMTP credentials out of Git.

## Deployment notes

Configure production database credentials for the hosting provider; local settings in `db.php` will not work on a hosted database. Keep database exports containing private records and backups outside this repository.
