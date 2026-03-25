<?php
include("conexion.php");
include("funciones.php");

if ($_POST) {

    $codigo = generarCodigo($conn);

    $sql = "INSERT INTO empalmes 
    (codigo_cliente, nombre_cliente, rut, telefono, sector, comuna, potencia, canal, estado)
    VALUES (
        '$codigo',
        '$_POST[nombre]',
        '$_POST[rut]',
        '$_POST[telefono]',
        '$_POST[sector]',
        '$_POST[comuna]',
        '$_POST[potencia]',
        '$_POST[canal]',
        'INGRESADO'
    )";

    $conn->query($sql);

    echo "<h3>Empalme creado con código: $codigo</h3>";
}
?>

<h2>Nuevo Empalme</h2>

<form method="POST">
Nombre: <input name="nombre"><br>
RUT: <input name="rut"><br>
Teléfono: <input name="telefono"><br>
Sector: <input name="sector"><br>
Comuna: <input name="comuna"><br>
Potencia: <input name="potencia"><br>
Canal: <input name="canal"><br><br>
<button>Guardar</button>
</form>

<br><a href="dashboard.php">⬅ Volver</a>