<?php
/**
 * Power Athletes: envío del formulario de contacto (fase 1, hosting compartido).
 * Sustituir por el endpoint de Django cuando exista el backend.
 *
 * PENDIENTE: configurar $to con el email real del cliente.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$to = 'CAMBIAR@powerathletes.es';
$from = 'web@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

function respond(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Método no permitido.']);
}

// Honeypot: los bots rellenan el campo oculto.
if (!empty($_POST['website'])) {
    respond(200, ['ok' => true]);
}

$clean = static fn (string $key, int $max = 200): string =>
    trim(mb_substr(str_replace(["\r", "\n"], ' ', (string) ($_POST[$key] ?? '')), 0, $max));

$nombre = $clean('nombre');
$email = filter_var($clean('email'), FILTER_VALIDATE_EMAIL) ?: '';
$telefono = $clean('telefono', 40);
$servicio = $clean('servicio', 80);
$mensaje = trim(mb_substr((string) ($_POST['mensaje'] ?? ''), 0, 5000));
$privacidad = ($_POST['privacidad'] ?? '') === '1';

if ($nombre === '' || $email === '' || $telefono === '' || $servicio === '' || $mensaje === '' || !$privacidad) {
    respond(422, ['ok' => false, 'error' => 'Revisa los campos obligatorios.']);
}

$subject = '=?UTF-8?B?' . base64_encode("Nuevo contacto web: $servicio") . '?=';
$body = "Nombre: $nombre\nEmail: $email\nTeléfono: $telefono\nServicio: $servicio\n\nMensaje:\n$mensaje\n";
$headers = implode("\r\n", [
    "From: Power Athletes Web <$from>",
    "Reply-To: $email",
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
]);

if (!mail($to, $subject, $body, $headers)) {
    respond(500, ['ok' => false, 'error' => 'No hemos podido enviar el mensaje. Inténtalo más tarde.']);
}

respond(200, ['ok' => true]);
