<?php
declare(strict_types=1);

/**
 * Minimal mailer: SMTP over SSL/TLS with AUTH LOGIN when configured, otherwise PHP mail().
 * Leads are always stored in the database first, so a mail failure never loses an enquiry.
 */
final class Mailer
{
    public static function send(string $subject, string $body, ?string $replyTo = null): bool
    {
        $to = (string) config('mail.to');
        $from = (string) config('mail.from');
        $fromName = (string) config('mail.from_name');
        $headers = [
            'From' => self::encode($fromName) . " <$from>",
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
            'X-Mailer' => 'DubaiPergola',
        ];
        if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers['Reply-To'] = $replyTo;
        }
        try {
            if (config('mail.smtp.host')) {
                return self::smtp($to, $from, $subject, $body, $headers);
            }
            $h = '';
            foreach ($headers as $k => $v) {
                $h .= "$k: $v\r\n";
            }
            return mail($to, self::encode($subject), $body, $h, '-f' . $from);
        } catch (Throwable $e) {
            log_line('mail.log', 'Mail error: ' . $e->getMessage());
            return false;
        }
    }

    private static function encode(string $s): string
    {
        return '=?UTF-8?B?' . base64_encode($s) . '?=';
    }

    private static function smtp(string $to, string $from, string $subject, string $body, array $headers): bool
    {
        $c = config('mail.smtp');
        $host = ($c['secure'] === 'ssl' ? 'ssl://' : '') . $c['host'];
        $fp = @stream_socket_client("$host:{$c['port']}", $errno, $errstr, 15);
        if (!$fp) {
            throw new RuntimeException("SMTP connect failed: $errstr");
        }
        stream_set_timeout($fp, 15);
        $read = function () use ($fp): string {
            $data = '';
            while (($line = fgets($fp, 515)) !== false) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };
        $cmd = function (string $c, array $ok) use ($fp, $read): string {
            fwrite($fp, $c . "\r\n");
            $r = $read();
            if (!in_array((int) substr($r, 0, 3), $ok, true)) {
                throw new RuntimeException('SMTP error after ' . strtok($c, ' ') . ': ' . trim($r));
            }
            return $r;
        };
        $read();
        $ehlo = parse_url((string) config('base_url'), PHP_URL_HOST) ?: 'localhost';
        $cmd("EHLO $ehlo", [250]);
        if ($c['secure'] === 'tls') {
            $cmd('STARTTLS', [220]);
            stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $cmd("EHLO $ehlo", [250]);
        }
        $cmd('AUTH LOGIN', [334]);
        $cmd(base64_encode($c['user']), [334]);
        $cmd(base64_encode($c['pass']), [235]);
        $cmd("MAIL FROM:<$from>", [250]);
        $cmd("RCPT TO:<$to>", [250, 251]);
        $cmd('DATA', [354]);
        $msg = 'To: ' . $to . "\r\nSubject: " . self::encode($subject) . "\r\nDate: " . date('r') . "\r\n";
        foreach ($headers as $k => $v) {
            $msg .= "$k: $v\r\n";
        }
        $msg .= "\r\n" . preg_replace('/^\./m', '..', str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body)));
        $cmd($msg . "\r\n.", [250]);
        $cmd('QUIT', [221]);
        fclose($fp);
        return true;
    }
}
