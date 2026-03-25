<?php
include("conexion.php");

if (isset($_GET['accion'])) {
    $id = $_GET['id'];

    if ($_GET['accion'] == "enviar") {
        $conn->query("UPDATE empalmes SET estado='EN TERRENO', fecha_envio_tecnico=NOW() WHERE id=$id");
    }

    if ($_GET['accion'] == "conectar") {
        $conn->query("UPDATE empalmes SET estado='CONECTADO', fecha_conexion=NOW() WHERE id=$id");
    }
}

$res = $conn->query("SELECT * FROM empalmes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Listado de Empalmes</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn-enviar { background: #f39c12; }
        .btn-conectar { background: #2ecc71; }

        .estado {
            padding: 5px;
            border-radius: 5px;
            color: white;
        }

        .INGRESADO { background: #3498db; }
        .EN\ TERRENO { background: #f39c12; }
        .CONECTADO { background: #2ecc71; }

    </style>
</head>

<body>

<h2>Listado de Empalmes</h2>

<table>
<tr>
    <th>Código</th>
    <th>Cliente</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['codigo_cliente']; ?></td>
    <td><?php echo $row['nombre_cliente']; ?></td>

    <td>
        <span class="estado <?php echo $row['estado']; ?>">
            <?php echo $row['estado']; ?>
        </span>
    </td>

    <td>

    <?php if ($row['estado'] == 'INGRESADO') { ?>
        <a href="?accion=enviar&id=<?php echo $row['id']; ?>">
            <button class="btn btn-enviar">Enviar a Terreno</button>
        </a>
    <?php } ?>

    <?php if ($row['estado'] == 'EN TERRENO') { ?>
        <a href="?accion=conectar&id=<?php echo $row['id']; ?>">
            <button class="btn btn-conectar">Conectar</button>
        </a>
    <?php } ?>

    </td>
</tr>

<?php } ?>

</table>

<br><a href="dashboard.php">⬅ Volver</a>

</body>
</html>