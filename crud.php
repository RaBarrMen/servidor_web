<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=no_auth');
    exit;
}
require 'db.php';

// Actualizar (Prepared Statement)
if (isset($_POST['actualizar'])) {
    $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?");
    $stmt->execute([$_POST['nombre'], $_POST['email'], $_POST['id']]);
}

// Eliminar (Prepared Statement)
if (isset($_POST['eliminar'])) {
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$_POST['id']]);
}

// Consultar
$stmt = $pdo->query("SELECT id, nombre, email, fecha_registro FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panel CRUD</title>
</head>
<body>
    <h2>Panel CRUD de Usuarios</h2>
    <p><a href="logout.php">Cerrar sesión</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Fecha Registro</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <form method="POST">
                <td><?= $u['id'] ?></td>
                <td><input type="text" name="nombre" value="<?= htmlspecialchars($u['nombre']) ?>" required></td>
                <td><input type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>" required></td>
                <td><?= $u['fecha_registro'] ?></td>
                <td>
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button type="submit" name="actualizar">Actualizar</button>
                    <button type="submit" name="eliminar" onclick="return confirm('¿Eliminar usuario?')">Eliminar</button>
                </td>
            </form>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>