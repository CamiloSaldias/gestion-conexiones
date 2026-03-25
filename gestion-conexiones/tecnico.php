<?php
include("conexion.php");

if (isset($_GET['accion'])) {
    $id = $_GET['id'];

    if ($_GET['accion'] == "terreno") {
        $conn->query("UPDATE empalmes SET estado='EN TERRENO' WHERE id=$id");
    }

    if ($_GET['accion'] == "conectar") {
        $conn->query("UPDATE empalmes SET estado='CONECTADO', fecha_conexion=NOW() WHERE id=$id");
    }
}

$res = $conn->query("SELECT * FROM empalmes WHERE estado!='CONECTADO' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Área Técnica</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 10px;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .codigo {
            font-size: 18px;
            font-weight: bold;
        }

        .cliente {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
        }

        .btn-terreno {
            background: #f39c12;
        }

        .btn-conectar {
            background: #2ecc71;
        }

        .estado {
            font-size: 14px;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>

<h2>🚚 Área Técnica</h2>

<?php while($row = $res->fetch_assoc()) { ?>

<div class="card">

    <div class="codigo"><?php echo $row['codigo_cliente']; ?></div>
    <div class="cliente"><?php echo $row['nombre_cliente']; ?></div>

    <div class="estado">Estado: <?php echo $row['estado']; ?></div>

    <?php if ($row['estado'] == 'INGRESADO') { ?>
        <a href="?accion=terreno&id=<?php echo $row['id']; ?>">
            <button class="btn btn-terreno">EN TERRENO</button>
        </a>
    <?php } ?>

    <?php if ($row['estado'] == 'EN TERRENO') { ?>
        <a href="?accion=conectar&id=<?php echo $row['id']; ?>">
            <button class="btn btn-conectar">CONECTADO</button>
        </a>
    <?php } ?>

</div>

<?php } ?>

<br><a href="dashboard.php">⬅ Volver</a>

</body>
</html>