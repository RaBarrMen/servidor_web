<?php
require 'db.php';
$mensaje = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validaciones de entrada
    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
        $tipo = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo electrónico no es válido.";
        $tipo = "error";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
        $tipo = "error";
    } else {
        // Verificar si el correo ya existe antes de insertar
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $mensaje = "!!! El correo ya se encuentra registrado. Intenta con otro.";
            $tipo = "error";
        } else {
            // Inserción segura con Hash y Prepared Statements
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $hash]);

            $mensaje = "Usuario registrado exitosamente.";
            $tipo = "exito";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
</head>
<body>

<h2>Registro de Usuario</h2>

<?php if ($mensaje): ?>
    <p style="color: <?= ($tipo === 'error') ? 'red' : 'green' ?>; font-weight: bold;">
        <?= htmlspecialchars($mensaje) ?>
    </p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <input type="email" name="email" placeholder="Correo" required><br><br>
    <input type="password" name="password" placeholder="Contraseña (mín 8)" required minlength="8"><br><br>
    <button type="submit">Registrar</button>
</form>

<br>
<a href="login.php">Volver al Login</a>

</body>
</html>