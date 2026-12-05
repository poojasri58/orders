# Admin password reset setup

Forgot-password recovery sends a six-digit code to the Admin email address through Gmail SMTP. Codes expire after 10 minutes, are limited to five verification attempts, and can be resent after 60 seconds. The application stores only a SHA-256 hash of each code.

1. Run `password_reset_email_codes.sql` once against `orders_db`.
2. Turn on 2-Step Verification for the Gmail account, then create an App Password. Google requires 2-Step Verification to create an App Password; use the App Password here, not the regular Gmail password.
3. Set these environment variables for the Apache/PHP process:
   - `SMTP_HOST`: `smtp.gmail.com`.
   - `SMTP_PORT`: `587` (STARTTLS).
   - `SMTP_USERNAME`: the Gmail address used to send reset codes.
   - `SMTP_APP_PASSWORD`: the App Password created for this app.
4. Ensure PHP stream sockets and TLS are enabled, then restart Apache.

For WAMP, configure the values in the active Apache/vhost configuration using `SetEnv`. Keep the App Password out of source control. Google documents Gmail's SMTP host and port [here](https://support.google.com/mail/answer/7104828) and the App Password requirements [here](https://support.google.com/accounts/answer/185833).
