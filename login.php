<?php
session_start();
require 'db.php';

if (isset($_GET['error']) && $_GET['error'] === 'no_auth') {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Acceso denegado: Debes iniciar sesión para ingresar al sistema.</p>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: crud.php');
        exit;
    } else {
        echo "<p style='color:red;'>Credenciales inválidas</p>";
    }
}
?>

<h2>Iniciar Sesión</h2>
<form method="POST">
    <input type="email" name="email" placeholder="Correo" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <button type="submit">Entrar</button>
</form>
<br>
<a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>