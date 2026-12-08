<?php
/**
 * Envío de correos.
 *
 * Si en Ajustes › Avisos por correo hay un servidor SMTP configurado (por ejemplo Gmail
 * con una contraseña de aplicación), se envía por SMTP autenticado, que es lo que mejor
 * llega a la bandeja de entrada. Si no, se usa la función mail() del servidor.
 */

/** Correo al que llegan los avisos del formulario. */
function notify_address(): string
{
    foreach ([setting('notify_email'), (string)cfg('notify_email', ''), setting('email')] as $to) {
        if ($to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return $to;
        }
    }
    return '';
}

/** Envía un correo. Devuelve '' si salió bien o el motivo del error. */
function send_mail(string $to, string $subject, string $text, string $html = '', string $replyTo = ''): string
{
    $host = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $host = preg_replace('/^www\./', '', $host);
    $smtpUser = setting('smtp_user');
    $from = $smtpUser !== '' && filter_var($smtpUser, FILTER_VALIDATE_EMAIL) ? $smtpUser : 'web@' . $host;
    $fromName = setting('name') . ' · Web';
    $replyTo = filter_var($replyTo, FILTER_VALIDATE_EMAIL) ? $replyTo : '';

    $boundary = 'b' . bin2hex(random_bytes(8));
    $enc = fn(string $s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
    $headers = [
        'Date: ' . date('r'),
        'From: ' . $enc($fromName) . " <$from>",
        'To: <' . $to . '>',
        'Subject: ' . $enc($subject),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $host . '>',
        'MIME-Version: 1.0',
    ];
    if ($replyTo !== '') {
        $headers[] = 'Reply-To: <' . $replyTo . '>';
    }
    if ($html !== '') {
        $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';
        $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($text))
            . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($html))
            . "--$boundary--\r\n";
    } else {
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $headers[] = 'Content-Transfer-Encoding: base64';
        $body = chunk_split(base64_encode($text));
    }

    if (setting('smtp_host') !== '') {
        return smtp_send($from, $to, implode("\r\n", $headers), $body);
    }
    // mail(): To y Subject van aparte
    $extra = array_values(array_filter($headers, fn($h) => !preg_match('/^(To|Subject):/i', $h)));
    $ok = @mail($to, $enc($subject), $body, implode("\r\n", $extra), '-f' . $from);
    return $ok ? '' : 'El servidor no pudo enviar el correo con mail(). Configura un servidor SMTP en Ajustes.';
}

function smtp_send(string $from, string $to, string $headers, string $body): string
{
    $host = setting('smtp_host');
    $port = (int)(setting('smtp_port') ?: 587);
    $user = setting('smtp_user');
    $pass = str_replace(' ', '', setting('smtp_pass'));
    $ssl = $port === 465;

    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true]]);
    $fp = @stream_socket_client(($ssl ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        return "No se pudo conectar con $host:$port ($errstr).";
    }
    stream_set_timeout($fp, 15);
    $read = function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $cmd = function (string $c, array $expect) use ($fp, $read): ?string {
        if ($c !== '') {
            fwrite($fp, $c . "\r\n");
        }
        $r = $read();
        return in_array((int)substr($r, 0, 3), $expect, true) ? null : trim($r);
    };
    $ehlo = 'EHLO ' . (preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost');
    $err = $cmd('', [220]) ?? $cmd($ehlo, [250]);
    if (!$err && !$ssl) {
        $err = $cmd('STARTTLS', [220]);
        if (!$err && !stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
            $err = 'No se pudo iniciar TLS.';
        }
        $err = $err ?? $cmd($ehlo, [250]);
    }
    if (!$err && $user !== '') {
        $err = $cmd('AUTH LOGIN', [334]) ?? $cmd(base64_encode($user), [334]) ?? $cmd(base64_encode($pass), [235]);
        if ($err) {
            $err = 'El servidor rechazó el usuario o la contraseña SMTP. ' . $err;
        }
    }
    if (!$err) {
        $err = $cmd("MAIL FROM:<$from>", [250]) ?? $cmd("RCPT TO:<$to>", [250, 251]) ?? $cmd('DATA', [354]);
    }
    if (!$err) {
        $data = preg_replace('/^\./m', '..', $headers . "\r\n\r\n" . $body);
        $err = $cmd($data . "\r\n.", [250]);
    }
    @fwrite($fp, "QUIT\r\n");
    fclose($fp);
    return $err ? 'SMTP: ' . $err : '';
}

/** Correo de aviso de un mensaje nuevo del formulario. */
function notify_new_message(array $d): string
{
    $to = notify_address();
    if ($to === '') {
        return 'No hay un correo configurado para recibir los avisos.';
    }
    $name = trim($d['first_name'] . ' ' . $d['last_name']);
    $text = "Tienes un mensaje nuevo desde tu web.\n\n"
        . "Nombre: $name\nCorreo: {$d['email']}\nTeléfono: " . ($d['phone'] ?: '—') . "\n\n"
        . "Mensaje:\n{$d['message']}\n\n"
        . "Responde a este correo para contestarle directamente.\n";
    $row = fn($k, $v) => '<tr><td style="padding:6px 12px 6px 0;color:#5b6b6b;white-space:nowrap">' . $k . '</td><td style="padding:6px 0;color:#0f2122">' . $v . '</td></tr>';
    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px;margin:0 auto;color:#0f2122">'
        . '<div style="background:#163031;color:#fff;padding:18px 22px;border-radius:12px 12px 0 0"><strong style="font-size:17px">Nuevo mensaje desde tu web</strong></div>'
        . '<div style="border:1px solid #dce7e5;border-top:0;padding:20px 22px;border-radius:0 0 12px 12px">'
        . '<table style="border-collapse:collapse;font-size:15px">'
        . $row('Nombre', e($name))
        . $row('Correo', '<a href="mailto:' . e($d['email']) . '">' . e($d['email']) . '</a>')
        . $row('Teléfono', e($d['phone'] ?: '—'))
        . '</table>'
        . '<p style="margin:18px 0 6px;color:#5b6b6b;font-size:14px">Mensaje</p>'
        . '<div style="white-space:pre-wrap;font-size:15px;line-height:1.55;background:#f4f7f6;border-radius:10px;padding:14px 16px">' . e($d['message']) . '</div>'
        . '<p style="margin-top:18px;font-size:13px;color:#5b6b6b">Responde a este correo para contestarle directamente.</p>'
        . '</div></div>';
    return send_mail($to, 'Nuevo mensaje de ' . $name . ' desde tu web', $text, $html, $d['email']);
}
