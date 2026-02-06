<?php
require_once "conexion.php";

$ldap = new LdapConnector();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["user"] ?? "";
    $pass = $_POST["pass"] ?? "";

    if ($ldap->authenticate($user, $pass)) {
        echo "Autenticación correcta. Bienvenido, $user";
    } else {
        echo "Credenciales incorrectas o usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login LDAP</title>
</head>
<body>
    <h2>Login con LDAP</h2>
    <form method="POST">
        Usuario: <input type="text" name="user"><br><br>
        Contraseña: <input type="password" name="pass"><br><br>
        <button type="submit">Iniciar sesión</button>
    </form>
</body>
</html>
