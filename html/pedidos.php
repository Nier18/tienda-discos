<?php
session_start();
include "includes/conexion.php";

if (!isset($_SESSION["usuario_id"])) {
    mysqli_close($con);
    header("Location: cuenta.php");
    exit();
}

$usuario = intval($_SESSION["usuario_id"]);

$nuevo = 0;
if (isset($_SESSION["pedido_nuevo"])) {
    $nuevo = $_SESSION["pedido_nuevo"];
    unset($_SESSION["pedido_nuevo"]);
}

$pedidos = mysqli_query($con, "SELECT * FROM pedidos WHERE usuario_id=$usuario ORDER BY fecha DESC, id DESC;");

$pagina = "cuenta";
$titulo = "Mis pedidos";
$subtitulo = "Lo que has comprado";
include "includes/encabezado.php";
?>
        <section class="container px-4 px-lg-5 py-5">
<?php
if ($nuevo > 0) {
    echo "<p class='aviso'>¡Gracias por tu compra! Tu pedido #" . $nuevo . " quedó registrado.</p>";
}

if (mysqli_num_rows($pedidos) == 0) {
?>
            <div class="vacio">
                <p>Todavía no has hecho ningún pedido.</p>
                <a class="btn btn-tienda mt-2" href="catalogo.php">Ir al catálogo</a>
            </div>
<?php
}

while ($pedido = mysqli_fetch_array($pedidos)) {
    $detalle = mysqli_query($con, "SELECT d.cantidad, d.precio_unitario, e.formato, a.titulo, ar.nombre AS artista
        FROM detalle_pedido d
        JOIN ediciones e ON e.id = d.edicion_id
        JOIN albumes a ON a.id = e.album_id
        JOIN artistas ar ON ar.id = a.artista_id
        WHERE d.pedido_id = " . $pedido["id"] . ";");
?>
            <h2 class="titulo-seccion">Pedido #<?php echo $pedido["id"]; ?> · <?php echo date("d/m/Y H:i", strtotime($pedido["fecha"])); ?> · <?php echo $pedido["estado"]; ?></h2>
            <div class="table-responsive mb-5">
            <table class="table tabla-tienda">
                <tr>
                    <th>Disco</th>
                    <th class="d-none d-md-table-cell">Formato</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th class="text-end">Subtotal</th>
                </tr>
<?php
    while ($row = mysqli_fetch_array($detalle)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["titulo"]) . " <small class='artista-carrito'>" . htmlspecialchars($row["artista"]) . "<span class='d-md-none'> · " . $row["formato"] . "</span></small></td>";
        echo "<td class='d-none d-md-table-cell'>" . $row["formato"] . "</td>";
        echo "<td>" . $row["cantidad"] . "</td>";
        echo "<td>$" . number_format($row["precio_unitario"], 2) . "</td>";
        echo "<td class='text-end'>$" . number_format($row["cantidad"] * $row["precio_unitario"], 2) . "</td>";
        echo "</tr>";
    }
?>
                <tr>
                    <td colspan="2" class="d-none d-md-table-cell"></td>
                    <td colspan="2" class="text-end"><strong>Total</strong></td>
                    <td class="text-end total-carrito">$<?php echo number_format($pedido["total"], 2); ?></td>
                </tr>
            </table>
            </div>
<?php
}
mysqli_close($con);
?>
        </section>
<?php include "includes/pie.php"; ?>
