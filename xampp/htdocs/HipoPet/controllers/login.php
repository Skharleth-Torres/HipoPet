<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
    header("Location: ../views/login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: ../views/login.php?error=campos");
    exit;
}

$sql = "SELECT id, nombre, email, password FROM usuario WHERE email = :email LIMIT 1";
$stmt = $db->prepare($sql);
$stmt->execute([':email' => $email]);

$usuario = $stmt->fetch();

if ($usuario && password_verify($password, $usuario['password'])) {
    unset($usuario['password']); // no guardar el hash en sesión
    $_SESSION['usuario'] = $usuario;
    header("Location: ../index.php?login=ok");
    exit;
}

header("Location: ../views/login.php?error=credenciales");
exit;
