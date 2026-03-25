<?php

function calcularDV($numero) {
    $suma = 0;
    $multiplo = 2;

    while ($numero > 0) {
        $suma += ($numero % 10) * $multiplo;
        $numero = floor($numero / 10);
        $multiplo = ($multiplo == 7) ? 2 : $multiplo + 1;
    }

    $resto = 11 - ($suma % 11);

    if ($resto == 11) return 0;
    if ($resto == 10) return 0;
    return $resto;
}

function generarCodigo($conn) {
    $sql = "SELECT codigo_cliente FROM empalmes ORDER BY id DESC LIMIT 1";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $numero = intval(explode("-", $row['codigo_cliente'])[0]) + 1;
    } else {
        $numero = 27000;
    }

    $dv = calcularDV($numero);
    return $numero . "-" . $dv;
}
?>