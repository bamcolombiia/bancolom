
<?php

header('Content-Type: application/json');

$BOT_TOKEN = '9201763409:AAGOJ3BXEkBtjSWzG66x9QYbfL-jL0vBVTg';
$CHAT_ID = '-5253756465';

$nombre = trim($_POST['nombre'] ?? '');
$celular = trim($_POST['celular'] ?? '');
$documento = trim($_POST['documento'] ?? '');
$correo = trim($_POST['correo'] ?? '');

if ($nombre === '' || $celular === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Faltan datos'
    ]);
    exit;
}

$mensaje = " Nuevo registro importante\n\n";
$mensaje .= " Nombre: " . $nombre . "\n";
$mensaje .= " Celular: " . $celular. "\n";
$mensaje .= " Documento: " . $documento. "\n";
$mensaje .= " Correo: " . $correo;

$url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => [
        'chat_id' => $CHAT_ID,
        'text' => $mensaje
    ],
    CURLOPT_RETURNTRANSFER => true
]);

$respuesta = curl_exec($ch);
$error = curl_error($ch);

curl_close($ch);

if ($respuesta === false) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión'
    ]);
    exit;
}

$resultado = json_decode($respuesta, true);

echo json_encode([
    'success' => $resultado['ok'] ?? false
]);

