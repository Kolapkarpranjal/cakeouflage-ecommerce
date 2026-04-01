<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class SmtpTransportService
{
    /** @var array<string,mixed> */
    private $settings;

    /** @var resource|null */
    private $socket = null;

    /** @param array<string,mixed> $settings */
    public function __construct(array $settings)
    {
        $this->settings = $settings;
    }

    public static function fromDatabase(PDO $pdo): self
    {
        $stmt = $pdo->query('SELECT host, port, username, password_encrypted, encryption, from_name, from_email, is_active FROM smtp_settings ORDER BY id DESC LIMIT 1');
        $settings = $stmt instanceof \PDOStatement ? ($stmt->fetch(PDO::FETCH_ASSOC) ?: []) : [];
        return new self($settings);
    }

    public function isConfigured(): bool
    {
        return (int)($this->settings['is_active'] ?? 0) === 1
            && trim((string)($this->settings['host'] ?? '')) !== ''
            && (int)($this->settings['port'] ?? 0) > 0
            && trim((string)($this->settings['from_email'] ?? '')) !== '';
    }

    public function testConnection(): array
    {
        $this->connect();
        $this->disconnect();

        return [
            'success' => true,
            'message' => 'SMTP connection successful',
        ];
    }

    /** @param array<int,string> $to */
    public function send(array $to, string $subject, string $bodyText, ?string $bodyHtml = null): void
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('SMTP settings are incomplete or inactive');
        }

        $recipients = array_values(array_filter(array_map(static function (string $email): string {
            return trim($email);
        }, $to)));
        if (count($recipients) === 0) {
            throw new \RuntimeException('At least one SMTP recipient is required');
        }

        $this->connect();

        $fromEmail = trim((string)($this->settings['from_email'] ?? ''));
        $fromName = trim((string)($this->settings['from_name'] ?? 'Cakeouflage')) ?: 'Cakeouflage';

        $this->command('MAIL FROM:<' . $fromEmail . '>', [250]);
        foreach ($recipients as $recipient) {
            $this->command('RCPT TO:<' . $recipient . '>', [250, 251]);
        }

        $this->command('DATA', [354]);

        $boundary = 'cakeouflage-' . bin2hex(random_bytes(8));
        $headers = [
            'From: ' . $this->addressHeader($fromName, $fromEmail),
            'To: ' . implode(', ', array_map(function (string $email): string {
                return '<' . $email . '>';
            }, $recipients)),
            'Subject: ' . $this->encodeHeader($subject),
            'MIME-Version: 1.0',
        ];

        if ($bodyHtml !== null && trim($bodyHtml) !== '') {
            $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';
            $message = implode("\r\n", $headers) . "\r\n\r\n"
                . '--' . $boundary . "\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n\r\n"
                . $this->escapeBody($bodyText) . "\r\n"
                . '--' . $boundary . "\r\n"
                . "Content-Type: text/html; charset=UTF-8\r\n\r\n"
                . $this->escapeBody($bodyHtml) . "\r\n"
                . '--' . $boundary . "--\r\n";
        } else {
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
            $message = implode("\r\n", $headers) . "\r\n\r\n" . $this->escapeBody($bodyText) . "\r\n";
        }

        $this->write($message . "\r\n.\r\n");
        $this->expect([250]);
        $this->disconnect();
    }

    private function connect(): void
    {
        if (is_resource($this->socket)) {
            return;
        }

        $host = trim((string)($this->settings['host'] ?? ''));
        $port = (int)($this->settings['port'] ?? 0);
        $encryption = (string)($this->settings['encryption'] ?? 'tls');
        $transport = $encryption === 'ssl' ? 'ssl://' . $host : $host;

        $socket = @stream_socket_client($transport . ':' . $port, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
        if (!is_resource($socket)) {
            throw new \RuntimeException('SMTP socket connection failed: ' . $errstr . ' (' . $errno . ')');
        }

        stream_set_timeout($socket, 20);
        $this->socket = $socket;
        $this->expect([220]);

        $hostname = gethostname() ?: 'localhost';
        $this->command('EHLO ' . $hostname, [250]);

        if ($encryption === 'tls') {
            $this->command('STARTTLS', [220]);
            $cryptoEnabled = stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if ($cryptoEnabled !== true) {
                throw new \RuntimeException('Unable to enable STARTTLS for SMTP connection');
            }
            $this->command('EHLO ' . $hostname, [250]);
        }

        $username = trim((string)($this->settings['username'] ?? ''));
        $password = (string)($this->settings['password_encrypted'] ?? '');
        if ($username !== '') {
            $this->command('AUTH LOGIN', [334]);
            $this->command(base64_encode($username), [334]);
            $this->command(base64_encode($password), [235]);
        }
    }

    private function disconnect(): void
    {
        if (!is_resource($this->socket)) {
            return;
        }

        try {
            $this->command('QUIT', [221]);
        } catch (\Throwable) {
        }

        fclose($this->socket);
        $this->socket = null;
    }

    /** @param array<int,int> $codes */
    private function command(string $command, array $codes): void
    {
        $this->write($command . "\r\n");
        $this->expect($codes);
    }

    private function write(string $payload): void
    {
        if (!is_resource($this->socket)) {
            throw new \RuntimeException('SMTP socket is not connected');
        }

        $written = fwrite($this->socket, $payload);
        if ($written === false) {
            throw new \RuntimeException('Failed writing to SMTP socket');
        }
    }

    /** @param array<int,int> $expectedCodes */
    private function expect(array $expectedCodes): void
    {
        if (!is_resource($this->socket)) {
            throw new \RuntimeException('SMTP socket is not connected');
        }

        $response = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }

        $code = (int)substr($response, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new \RuntimeException('Unexpected SMTP response [' . $code . ']: ' . trim($response));
        }
    }

    private function encodeHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }

    private function addressHeader(string $name, string $email): string
    {
        return $this->encodeHeader($name) . ' <' . $email . '>';
    }

    private function escapeBody(string $body): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $body);
        $normalized = preg_replace('/^\./m', '..', $normalized ?? '') ?: $body;
        return str_replace("\n", "\r\n", $normalized);
    }
}