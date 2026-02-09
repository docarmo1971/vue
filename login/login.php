<?php
header('Content-Type: application/json');

// 1. Leer datos
$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

// 2. Validaciones básicas
if (empty($login) || empty($password)) {
    echo json_encode([
        'ok' => false,
        'error' => 'Email y contraseña obligatorios'
    ]);
    exit;
}

// 3. Conexión BD (AJUSTA DATOS)
$mysqli = new mysqli("localhost", "usuario", "password", "tu_bd");

if ($mysqli->connect_error) {
    echo json_encode([
        'ok' => false,
        'error' => 'Error de conexión a la BD'
    ]);
    exit;
}

// 4. Preparar consulta
$stmt = $mysqli->prepare("SELECT login, password FROM usuarios WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// 5. Usuario existe
if (!$user) {
    echo json_encode([
        'ok' => false,
        'error' => 'Usuario no existe'
    ]);
    exit;
}

// 6. Verificar contraseña
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'ok' => false,
        'error' => 'Contraseña incorrecta'
    ]);
    exit;
}

// 7. Login OK
echo json_encode([
    'ok' => true,
    'user_id' => $user['id']
]);

$stmt->close();
$mysqli->close();
