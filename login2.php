<?php
require_once 'conexion.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $base->prepare($sql);
    $stmt->bindValue(":email", $email);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if($usuario && password_verify($contrasena, $usuario["contrasena"])){
        session_start();
        $_SESSION["usuario"] = $usuario["nombre"];
        header("Location: zona_registrados.php");
        exit();
    } else {
        $error = "Email o contraseña incorrectos.";
    }
}
?>
<html>
<head>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<h2>Iniciar Sesión</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" action="">
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="contrasena" required><br>
    <input type="submit" value="Iniciar Sesión">
</form>
<p>¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a>.</p>
</body>
</html>
