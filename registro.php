<?php
require_once 'conexion.php';
$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $contrasena = $_POST["contrasena"];

    // Validar que no estén vacíos
    if(empty($nombre) || empty($email) || empty($contrasena)){
        $error = "Todos los campos son obligatorios.";
    } else {
        // Hashear la contraseña
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);

        // Insertar en la base de datos
        $sql = "INSERT INTO usuarios (nombre, email, contrasena) VALUES (:nombre, :email, :contrasena)";
        $stmt = $base->prepare($sql);
        $stmt->bindValue(":nombre", $nombre);
        $stmt->bindValue(":email", $email);
        $stmt->bindValue(":contrasena", $hash);

        if($stmt->execute()){
            $exito = "Usuario registrado correctamente! Puedes <a href='login.php'>iniciar sesión</a>.";
        } else {
            $error = "Error al registrar el usuario.";
        }
    }
}
?>
<html>
<head>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<h2>Registro de Usuario</h2>
<?php 
if(!empty($error)) echo "<p style='color:red;'>$error</p>";
if(!empty($exito)) echo "<p style='color:green;'>$exito</p>";
?>
<form method="post" action="">
    Nombre y Apellido: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="contrasena" required><br>
    <input type="submit" value="Registrarme">
</form>
<p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>
</body>
</html>
