<?php
/*
 * Envoi d'un courriel par SMTP (SSL, STARTTLS ou en clair), sans dépendance externe.
 * Utilisé par inc/contact-form.php.
 */

final class SmtpMailer
{
    /** @var resource */
    private $socket;

    public function __construct(private array $smtp)
    {
    }

    /**
     * @param array<int, array{name: string, path: string, type: string}> $attachments
     */
    public function send(string $to, string $subject, string $body, string $replyTo = '', array $attachments = []): void
    {
        $message = $this->buildMessage($to, $subject, $body, $replyTo, $attachments);

        $this->connect();
        try {
            $this->command('MAIL FROM:<' . $this->smtp['from'] . '>', 250);
            $this->command('RCPT TO:<' . $to . '>', [250, 251]);
            $this->command('DATA', 354);
            $data = preg_replace('/^\./m', '..', $message);
            $this->command($data . "\r\n.", 250);
            $this->command('QUIT', 221);
        } finally {
            fclose($this->socket);
        }
    }

    private function connect(): void
    {
        $secure = $this->smtp['secure'] ?? '';
        $host = $this->smtp['host'];
        $port = (int) ($this->smtp['port'] ?? ($secure === 'ssl' ? 465 : 587));
        $target = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;

        $socket = @stream_socket_client($target, $errno, $error, 15, STREAM_CLIENT_CONNECT, stream_context_create());
        if (!$socket) {
            throw new RuntimeException("Connexion SMTP impossible ($target) : $error");
        }
        $this->socket = $socket;
        stream_set_timeout($this->socket, 15);

        $this->expect(220);
        $ehloHost = gethostname() ?: 'localhost';
        $this->command("EHLO $ehloHost", 250);

        if ($secure === 'tls') {
            $this->command('STARTTLS', 220);
            if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('Échec du chiffrement STARTTLS');
            }
            $this->command("EHLO $ehloHost", 250);
        }

        if (!empty($this->smtp['user'])) {
            $this->command('AUTH LOGIN', 334);
            $this->command(base64_encode($this->smtp['user']), 334);
            $this->command(base64_encode($this->smtp['pass'] ?? ''), 235);
        }
    }

    private function command(string $line, int|array $expected): string
    {
        fwrite($this->socket, $line . "\r\n");
        return $this->expect($expected);
    }

    private function expect(int|array $expected): string
    {
        $response = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        $code = (int) substr($response, 0, 3);
        if (!in_array($code, (array) $expected, true)) {
            throw new RuntimeException('Réponse SMTP inattendue : ' . trim($response));
        }
        return $response;
    }

    private function buildMessage(string $to, string $subject, string $body, string $replyTo, array $attachments): string
    {
        $clean = fn (string $value) => trim(str_replace(["\r", "\n"], '', $value));
        $encode = fn (string $value) => '=?UTF-8?B?' . base64_encode($clean($value)) . '?=';
        $domain = substr(strrchr($this->smtp['from'], '@') ?: '@localhost', 1);

        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . $encode($this->smtp['from_name'] ?? '') . ' <' . $clean($this->smtp['from']) . '>',
            'To: <' . $clean($to) . '>',
            'Subject: ' . $encode($subject),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
            'MIME-Version: 1.0',
        ];
        if ($replyTo !== '') {
            $headers[] = 'Reply-To: <' . $clean($replyTo) . '>';
        }

        $text = "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($body));

        if (!$attachments) {
            return implode("\r\n", $headers) . "\r\n" . $text;
        }

        $boundary = 'guji-' . bin2hex(random_bytes(12));
        $headers[] = "Content-Type: multipart/mixed; boundary=\"$boundary\"";
        $parts = "--$boundary\r\n" . $text;
        foreach ($attachments as $file) {
            $name = $encode($file['name']);
            $parts .= "--$boundary\r\n"
                . 'Content-Type: ' . $clean($file['type'] ?: 'application/octet-stream') . "; name=\"$name\"\r\n"
                . "Content-Transfer-Encoding: base64\r\n"
                . "Content-Disposition: attachment; filename=\"$name\"\r\n\r\n"
                . chunk_split(base64_encode(file_get_contents($file['path'])));
        }
        return implode("\r\n", $headers) . "\r\n\r\n" . $parts . "--$boundary--\r\n";
    }
}
