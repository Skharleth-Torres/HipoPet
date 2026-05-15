<?php
require_once __DIR__ . "/../config/conexion.php";

$error = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registro'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passwordPlano = $_POST['password'] ?? '';
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '' || $email === '' || $passwordPlano === '') {
        $error = 'Completa los campos obligatorios.';
    } else {
        $stmt = $db->prepare("SELECT id FROM usuario WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $error = 'Ese correo ya está registrado.';
        } else {
            $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

            try {
                $sql = "INSERT INTO usuario (nombre, email, password, direccion)
                        VALUES (:nombre, :email, :password, :direccion)";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre,
                    ':email' => $email,
                    ':password' => $passwordHash,
                    ':direccion' => $direccion
                ]);

                header("Location: login.php?registro=ok");
                exit;
            } catch (PDOException $e) {
                $error = 'No se pudo registrar el usuario. Revisa la estructura de la tabla usuario.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
<div class="container">
    <h2>Registro</h2>

    <?php if ($error): ?>
        <p class="error-msg"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="text" name="direccion" placeholder="Dirección">
        <button type="submit" name="registro">Registrarse</button>
    </form>

    <a href="login.php">Ya tengo cuenta</a>
</div>
</body>
</html>
