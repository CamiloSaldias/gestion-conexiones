<?php
session_start();
include("conexion.php");

if ($_POST) {
    $user = $_POST['usuario'];
    $pass = md5($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE usuario='$user' AND password='$pass'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $_SESSION['usuario'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "Datos incorrectos";
    }
}
?>

<h2>Gestión de Conexiones</h2>

<form method="POST">
    Usuario: <input name="usuario"><br><br>
    Contraseña: <input type="password" name="password"><br><br>
    <button>Ingresar</button>
</form>