<?php
/**
 * Citas: puente entre el calendario de la web y las Reservas de Matrix.
 *
 * La web nunca guarda las citas: pide los huecos libres a Matrix y le envía la reserva.
 * Matrix valida, bloquea el horario, crea el evento en Google Calendar, manda la
 * confirmación al cliente y te avisa. Por defecto usa el tipo de cita «reunion».
 */

/** URLs de la API de Matrix para el tipo de cita configurado (primero la local del servidor). */
function booking_endpoints(): array
{
    $slug = preg_replace('/[^a-z0-9-]/', '', setting('booking_slug') ?: 'reunion') ?: 'reunion';
    $urls = [];
    foreach ([setting('booking_api'), 'http://127.0.0.1:3100', 'https://matrix.juliojimenezdev.com'] as $base) {
        if ($base !== '' && !in_array($base, $urls, true)) {
            $urls[] = rtrim($base, '/');
        }
    }
    return array_map(fn($b) => "$b/r/$slug/api", $urls);
}

/** Llama a la API de Matrix. Devuelve [código HTTP, datos] o [0, null] si no responde. */
function booking_call(string $method, ?array $body = null): array
{
    foreach (booking_endpoints() as $url) {
        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
        ];
        if ($method === 'POST') {
            $opts[CURLOPT_POST] = true;
            $opts[CURLOPT_POSTFIELDS] = json_encode($body ?? []);
        }
        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $data = is_string($raw) ? json_decode($raw, true) : null;
        if ($code > 0 && is_array($data)) {
            return [$code, $data];
        }
        if ($method === 'POST' && $code > 0) {
            return [$code, null]; // una reserva no se reintenta en otra URL si el servidor respondió
        }
    }
    return [0, null];
}

function booking_json(int $code, array $data): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** GET /cita/horarios */
function site_booking_slots(): never
{
    [$code, $data] = booking_call('GET');
    if ($code === 200 && isset($data['slots'])) {
        booking_json(200, [
            'name' => $data['name'] ?? 'Reunión',
            'durationMin' => (int)($data['durationMin'] ?? 30),
            'location' => $data['location'] ?? null,
            'today' => $data['today'] ?? date('Y-m-d'),
            'slots' => $data['slots'],
            'token' => form_token_value(),
        ]);
    }
    booking_json(503, ['error' => $data['error'] ?? 'El calendario no está disponible en este momento. Escríbeme por WhatsApp o por el formulario.']);
}

/** POST /cita */
function site_booking_create(): never
{
    $in = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($in)) {
        booking_json(400, ['error' => 'Solicitud no válida.']);
    }
    if (!form_token_valid((string)($in['token'] ?? ''))) {
        booking_json(400, ['error' => 'La página caducó. Recárgala e inténtalo de nuevo.']);
    }
    if (!empty($in['website'])) {
        booking_json(201, ['ok' => true, 'when' => '']); // campo trampa: bot
    }
    $body = [];
    foreach (['start' => 40, 'name' => 120, 'email' => 255, 'phone' => 40, 'notes' => 2000] as $k => $max) {
        $body[$k] = mb_substr(trim((string)($in[$k] ?? '')), 0, $max);
    }
    $body['notes'] = trim("Reservada desde juliojimenezdev.com\n" . $body['notes']);
    [$code, $data] = booking_call('POST', $body);
    if ($code === 201 && !empty($data['ok'])) {
        booking_json(201, ['ok' => true, 'when' => $data['when'] ?? '']);
    }
    if ($code === 0) {
        booking_json(503, ['error' => 'No se pudo conectar con el calendario. Inténtalo de nuevo o escríbeme por WhatsApp.']);
    }
    booking_json(422, ['error' => $data['error'] ?? 'No se pudo reservar. Inténtalo de nuevo.', 'fieldErrors' => $data['fieldErrors'] ?? null]);
}
