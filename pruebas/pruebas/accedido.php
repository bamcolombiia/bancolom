<?php
declare(strict_types=1);
require __DIR__ . '/db.php';
iniciar_sesion_segura();
if (empty($_SESSION['usuario_id'])) {
    header('Location: index.php#login');
    exit;
}
$usuario = htmlspecialchars((string)$_SESSION['usuario'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Accedido correctamente |</title>
<style>*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f5f8f7;color:#1d2b29;font:16px system-ui,sans-serif}.card{width:min(100%,520px);padding:48px 36px;background:white;border:1px solid #e5ece9;border-radius:24px;text-align:center;box-shadow:0 20px 60px #193b3212}.mark{margin:0 auto 22px;width:64px;height:64px;border-radius:50%;display:grid;place-items:center;background:#e8f7f2;color:#07866f;font-size:34px;font-weight:700}h1{margin:0 0 10px;font-size:clamp(26px,6vw,36px)}p{color:#60716d;line-height:1.6}.user{font-weight:700;color:#253d38}.button{display:inline-flex;margin-top:20px;padding:12px 20px;border-radius:12px;background:#087e70;color:white;text-decoration:none;font-weight:700}.button:hover{background:#06695e}</style></head>
<body><main class="card"><div class="mark" aria-hidden="true">✓</div><h1>Accedido correctamente</h1><p>Bienvenido, <span class="user"><?= $usuario ?></span>. Tu sesión se inició correctamente.</p><a class="button" href="salir.php">Cerrar sesión</a></main></body></html>
