<?php
$error = $_GET['error'] ?? '';
$registro = $_GET['registro'] ?? '';
$logout = $_GET['logout'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head> 
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../public/css/styles.css">

    <style>
        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .error-msg {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>

    <?php if ($registro === 'ok'): ?>
        <p class="success-msg">Te has registrado correctamente. Ahora puedes iniciar sesión.</p>
    <?php endif; ?>

    <?php if ($logout === 'ok'): ?>
        <p class="success-msg">Has cerrado sesión correctamente.</p>
    <?php endif; ?>

    <div id="error"></div>

    <form method="POST" action="../controllers/login.php">
        <input
            type="email"
            name="email"
            placeholder="Email"
            required
            class="<?= $error ? 'input-error' : '' ?>"
        >

        <input
            type="password"
            name="password"
            placeholder="Contraseña"
            required
            class="<?= $error ? 'input-error' : '' ?>"
        >

        <?php if ($error === 'credenciales'): ?>
            <p class="error-msg">Correo o contraseña incorrectos</p>
        <?php elseif ($error === 'campos'): ?>
            <p class="error-msg">Completa todos los campos</p>
        <?php endif; ?>

        <button type="submit" name="login">Entrar</button>
    </form>

    <a href="registro.php">Crear cuenta</a>
    <a href="../index.php" class="back-home-btn">← Volver al inicio</a>
</div>

<script src="../public/js/script.js"></script>
<script>
if (
    window.location.search.includes("error") ||
    window.location.search.includes("registro") ||
    window.location.search.includes("logout")
) {
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>
</body>
</html>
