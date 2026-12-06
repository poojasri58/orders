<?php
/** Send a plain-text transactional email through authenticated Gmail SMTP. */
function smtpReadResponse($socket): string
{
    $response = "";
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            throw new RuntimeException("SMTP server closed the connection unexpectedly.");
        }
        $response .= $line;
    } while (strlen($line) >= 4 && $line[3] === "-");

    return $response;
}

function smtpExpect($socket, array $expectedCodes): string
{
    $response = smtpReadResponse($socket);
    $code = (int)substr($response, 0, 3);
    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException("SMTP server returned " . $code . ".");
    }
    return $response;
}

function smtpCommand($socket, string $command, array $expectedCodes): string
{
    if (fwrite($socket, $command . "\r\n") === false) {
        throw new RuntimeException("Could not write to the SMTP server.");
    }
    return smtpExpect($socket, $expectedCodes);
}

function smtpSetting(string $name, string $default = ""): string
{
    static $localConfig = null;
    if ($localConfig === null) {
        $configPath = __DIR__ . "/private-config/email.local.php";
        $loadedConfig = is_file($configPath) ? require $configPath : [];
        $localConfig = is_array($loadedConfig) ? $loadedConfig : [];
    }

    $value = getenv($name);
    if ($value === false || $value === "") {
        $value = $_SERVER[$name] ?? ($localConfig[$name] ?? $default);
    }
    return trim((string)$value);
}

function sendTransactionalEmail(string $to, string $subject, string $text): bool
{
    $host = smtpSetting("SMTP_HOST", "smtp.gmail.com");
    $port = (int)smtpSetting("SMTP_PORT", "587");
    $username = smtpSetting("SMTP_USERNAME");
    $appPassword = preg_replace('/\s+/', '', smtpSetting("SMTP_APP_PASSWORD"));

    $problems = [];
    if ($host !== "smtp.gmail.com") {
        $problems[] = "SMTP_HOST must be smtp.gmail.com";
    }
    if ($port !== 587) {
        $problems[] = "SMTP_PORT must be 587";
    }
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $problems[] = "SMTP_USERNAME is missing or invalid";
    }
    if (strlen($appPassword) !== 16) {
        $problems[] = "SMTP_APP_PASSWORD must be the complete 16-character App Password";
    }
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $problems[] = "recipient email is invalid";
    }
    if (preg_match('/[\r\n]/', $subject)) {
        $problems[] = "email subject is invalid";
    }

    if ($problems) {
        error_log("Password reset email not sent: " . implode("; ", $problems) . ".");
        return false;
    }

    $socket = null;
    try {
        $errno = 0;
        $error = "";
        $socket = stream_socket_client(
            "tcp://" . $host . ":" . $port,
            $errno,
            $error,
            15,
            STREAM_CLIENT_CONNECT
        );
        if ($socket === false) {
            throw new RuntimeException("SMTP connection failed (" . $errno . "): " . $error);
        }
        stream_set_timeout($socket, 15);
        smtpExpect($socket, [220]);
        smtpCommand($socket, "EHLO localhost", [250]);
        smtpCommand($socket, "STARTTLS", [220]);

        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new RuntimeException("Could not establish encrypted SMTP connection.");
        }

        smtpCommand($socket, "EHLO localhost", [250]);
        smtpCommand($socket, "AUTH LOGIN", [334]);
        smtpCommand($socket, base64_encode($username), [334]);
        smtpCommand($socket, base64_encode($appPassword), [235]);
        smtpCommand($socket, "MAIL FROM:<" . $username . ">", [250]);
        smtpCommand($socket, "RCPT TO:<" . $to . ">", [250, 251]);
        smtpCommand($socket, "DATA", [354]);

        $encodedSubject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
        $body = str_replace(["\r\n", "\r"], "\n", $text);
        $body = str_replace("\n", "\r\n", $body);
        $body = preg_replace('/^\./m', '..', $body);
        $message = "From: BVR Brothers Jewellery and Works <" . $username . ">\r\n"
            . "To: <" . $to . ">\r\n"
            . "Subject: " . $encodedSubject . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit\r\n"
            . "Date: " . date(DATE_RFC2822) . "\r\n\r\n"
            . $body . "\r\n.\r\n";

        if (fwrite($socket, $message) === false) {
            throw new RuntimeException("Could not send email data to the SMTP server.");
        }
        smtpExpect($socket, [250]);
        smtpCommand($socket, "QUIT", [221]);
        fclose($socket);
        return true;
    } catch (Throwable $e) {
        error_log("Password reset email failed through Gmail SMTP: " . $e->getMessage());
        if (is_resource($socket)) {
            fclose($socket);
        }
        return false;
    }
}
