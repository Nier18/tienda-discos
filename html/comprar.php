<?php
session_start();
include "includes/conexion.php";

if (!isset($_SESSION["usuario_id"])) {
    mysqli_close($con);
    header("Location: cuenta.php");
    exit();
}

if (!isset($_SESSION["carrito"]) || count($_SESSION["carrito"]) == 0 || $_SERVER["REQUEST_METHOD"] != "POST") {
    mysqli_close($con);
    header("Location: carrito.php");
    exit();
}

$usuario = intval($_SESSION["usuario_id"]);
$error = "";
$total = 0;
$lineas = array();

mysqli_begin_transaction($con);

foreach ($_SESSION["carrito"] as $edicion => $cantidad) {
    $edicion = intval($edicion);
    $resultado = mysqli_query($con, "SELECT e.precio, e.existencias, a.titulo, e.formato FROM ediciones e JOIN albumes a ON a.id = e.album_id WHERE e.id=$edicion FOR UPDATE;");
    $row = mysqli_fetch_array($resultado);

    if (!$row || $row["existencias"] < $cantidad) {
        $error = "No hay suficientes existencias de uno de los discos de tu carrito. Revisa las cantidades.";
        break;
    }

    $total = $total + $cantidad * $row["precio"];
    $lineas[] = array($edicion, $cantidad, $row["precio"]);
}

if ($error == "") {
    mysqli_query($con, "INSERT INTO pedidos (usuario_id, total) VALUES ($usuario, $total);");
    $pedido = mysqli_insert_id($con);

    foreach ($lineas as $linea) {
        mysqli_query($con, "INSERT INTO detalle_pedido (pedido_id, edicion_id, cantidad, precio_unitario) VALUES ($pedido, $linea[0], $linea[1], $linea[2]);");
        mysqli_query($con, "UPDATE ediciones SET existencias = existencias - $linea[1] WHERE id=$linea[0];");
    }

    mysqli_commit($con);
    $_SESSION["carrito"] = array();
    $_SESSION["pedido_nuevo"] = $pedido;
    mysqli_close($con);
    header("Location: pedidos.php");
    exit();
}

mysqli_rollback($con);
mysqli_close($con);
$_SESSION["aviso_carrito"] = $error;
header("Location: carrito.php");
exit();
?>
