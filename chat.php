<?php
header('Content-Type: application/json');
$file = 'mensajes.txt';
if (!file_exists($file)) file_put_contents($file, '');

$action = $_GET['action'] ?? '';

if ($action === 'get') {
    $content = file_get_contents($file);
    $lines = $content ? explode("\n", trim($content)) : [];
    $messages = [];
    foreach ($lines as $line) {
        if (trim($line) === '') continue;
        $parts = explode('|', $line, 3);
        if (count($parts) === 3) {
            $messages[] = ['nombre' => $parts[0], 'texto' => $parts[1], 'hora' => $parts[2]];
        }
    }
    echo json_encode($messages);
    exit;
}

if ($action === 'send') {
    $nombre = trim($_POST['nombre'] ?? 'Oyente');
    $texto = trim($_POST['texto'] ?? '');
    if ($texto === '') { echo json_encode(['ok'=>false]); exit; }
    $nombre = htmlspecialchars(substr($nombre, 0, 30), ENT_QUOTES, 'UTF-8');
    $texto = htmlspecialchars(substr($texto, 0, 300), ENT_QUOTES, 'UTF-8');
    $hora = date('H:i');
    $line = "$nombre|$texto|$hora\n";
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    echo json_encode(['ok'=>true]);
    exit;
}

if ($action === 'clear') {
    $pass = $_POST['pass'] ?? '';
    if ($pass !== '56324') {
        echo json_encode(['ok'=>false, 'msg'=>'Contraseña incorrecta']);
        exit;
    }
    file_put_contents($file, '');
    echo json_encode(['ok'=>true]);
    exit;
}
?>