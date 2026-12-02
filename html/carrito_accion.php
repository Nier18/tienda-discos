<?php
session_start();
include "includes/conexion.php";

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = array();
}

$accion = "";
if (isset($_POST["accion"])) {
    $accion = $_POST["accion"];
}

$edicion = 0;
if (isset($_POST["edicion_id"])) {
    $edicion = intval($_POST["edicion_id"]);
}

if ($accion == "vaciar") {
    $_SESSION["carrito"] = array();
    $_SESSION["aviso_carrito"] = "Vaciaste el carrito.";
} elseif ($accion == "quitar") {
    unset($_SESSION["carrito"][$edicion]);
    $_SESSION["aviso_carrito"] = "Quitaste el disco del carrito.";
} elseif ($accion == "agregar" || $accion == "cambiar") {
    $resultado = mysqli_query($con, "SELECT existencias FROM ediciones WHERE id=$edicion;");
    $row = mysqli_fetch_array($resultado);

    if (!$row || $row["existencias"] == 0) {
        $_SESSION["aviso_carrito"] = "Esa edición ya no está disponible.";
    } else {
        if ($accion == "agregar") {
            $cantidad = 1;
            if (isset($_SESSION["carrito"][$edicion])) {
                $cantidad = $_SESSION["carrito"][$edicion] + 1;
            }
        } else {
            $cantidad = intval($_POST["cantidad"]);
        }

        if ($cantidad <= 0) {
            unset($_SESSION["carrito"][$edicion]);
            $_SESSION["aviso_carrito"] = "Quitaste el disco del carrito.";
        } else {
            if ($cantidad > $row["existencias"]) {
                $cantidad = $row["existencias"];
                $_SESSION["aviso_carrito"] = "Solo hay " . $cantidad . " disponibles de esa edición.";
            } elseif ($accion == "agregar") {
                $_SESSION["aviso_carrito"] = "Agregaste un disco al carrito.";
            } else {
                $_SESSION["aviso_carrito"] = "Actualizaste la cantidad.";
            }
            $_SESSION["carrito"][$edicion] = $cantidad;
        }
    }
}

mysqli_close($con);
header("Location: carrito.php");
exit();
?>
