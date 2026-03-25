<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Conexiones</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            font-size: 20px;
        }

        .menu {
            background: #34495e;
            padding: 10px;
        }

        .menu a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }

        .menu a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 20px;
        }

        .card {
            display: inline-block;
            width: 200px;
            padding: 20px;
            margin: 10px;
            color: white;
            border-radius: 10px;
            text-align: center;
            font-size: 18px;
        }

        .ingresado { background: #3498db; }
        .terreno { background: #f39c12; }
        .conectado { background: #2ecc71; }

    </style>
</head>

<body>

<div class="header">
    Sistema Gestión de Conexiones
</div>

<div class="menu">
    <a href="dashboard.php">🏠 Inicio</a>
    <a href="nuevo.php">➕ Nuevo Empalme</a>
    <a href="lista.php">📋 Empalmes</a>
    <a href="tecnico.php">🚚 Área Técnica</a>
    <a href="index.php">🔒 Salir</a>
</div>

<div class="container">

<?php
include("conexion.php");

$ingresados = $conn->query("SELECT COUNT(*) as total FROM empalmes WHERE estado='INGRESADO'")->fetch_assoc()['total'];
$terreno = $conn->query("SELECT COUNT(*) as total FROM empalmes WHERE estado='EN TERRENO'")->fetch_assoc()['total'];
$conectados = $conn->query("SELECT COUNT(*) as total FROM empalmes WHERE estado='CONECTADO'")->fetch_assoc()['total'];
?>

<div class="card ingresado">
    Ingresados<br><br>
    <?php echo $ingresados; ?>
</div>

<div class="card terreno">
    En Terreno<br><br>
    <?php echo $terreno; ?>
</div>

<div class="card conectado">
    Conectados<br><br>
    <?php echo $conectados; ?>
</div>

</div>

</body>
</html>