<?php
session_start();
include "includes/solo_admin.php";
include "includes/conexion.php";

$estados = array("Pendiente", "Enviado", "Entregado", "Cancelado");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pedido = intval($_POST["pedido_id"]);
    $estado = $_POST["estado"];
    if (in_array($estado, $estados)) {
        mysqli_query($con, "UPDATE pedidos SET estado = '$estado' WHERE id = $pedido;");
        $_SESSION["aviso_admin"] = "El pedido #" . $pedido . " ahora está " . strtolower($estado) . ".";
    }
    mysqli_close($con);
    header("Location: admin_pedidos.php");
    exit();
}

$aviso = "";
if (isset($_SESSION["aviso_admin"])) {
    $aviso = $_SESSION["aviso_admin"];
    unset($_SESSION["aviso_admin"]);
}

$pedidos = mysqli_query($con, "SELECT p.*, u.nombre, u.correo
    FROM pedidos p
    JOIN usuarios u ON u.id = p.usuario_id
    ORDER BY p.fecha DESC, p.id DESC;");

$resultado = mysqli_query($con, "SELECT COALESCE(SUM(total), 0) AS vendido FROM pedidos WHERE estado <> 'Cancelado';");
$vendido = mysqli_fetch_array($resultado);

$pagina = "admin";
$titulo = "Historial de pedidos";
$subtitulo = mysqli_num_rows($pedidos) . " pedidos · $" . number_format($vendido["vendido"], 2) . " vendidos";
include "includes/encabezado.php";
?>
        <section class="container px-4 px-lg-5 py-5">
<?php
if ($aviso != "") {
    echo "<p class='aviso'>" . $aviso . "</p>";
}
?>
            <a class="btn btn-tienda mb-4" href="admin.php">Volver al catálogo</a>
<?php
if (mysqli_num_rows($pedidos) == 0) {
    echo "<p class='texto-suave'>Todavía no hay pedidos.</p>";
}

while ($pedido = mysqli_fetch_array($pedidos)) {
    $detalle = mysqli_query($con, "SELECT d.cantidad, d.precio_unitario, e.formato, a.titulo, ar.nombre AS artista
        FROM detalle_pedido d
        JOIN ediciones e ON e.id = d.edicion_id
        JOIN albumes a ON a.id = e.album_id
        JOIN artistas ar ON ar.id = a.artista_id
        WHERE d.pedido_id = " . $pedido["id"] . ";");
?>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                <h2 class="titulo-seccion mb-0">Pedido #<?php echo $pedido["id"]; ?></h2>
                <form class="d-flex gap-2" action="admin_pedidos.php" method="post">
                    <input type="hidden" name="pedido_id" value="<?php echo $pedido["id"]; ?>" />
                    <select class="form-select form-select-sm selector-estado" name="estado">
<?php
    foreach ($estados as $e) {
        $sel = "";
        if ($e == $pedido["estado"]) {
            $sel = " selected";
        }
        echo "<option$sel>$e</option>";
    }
?>
                    </select>
                    <button class="btn btn-tienda btn-sm" type="submit">Cambiar</button>
                </form>
            </div>
            <p class="artista-carrito"><?php echo htmlspecialchars($pedido["nombre"]); ?> (<?php echo htmlspecialchars($pedido["correo"]); ?>) · <?php echo date("d/m/Y H:i", strtotime($pedido["fecha"])); ?></p>
            <div class="table-responsive mb-5">
            <table class="table tabla-tienda">
                <tr>
                    <th>Disco</th>
                    <th class="d-none d-md-table-cell">Formato</th>
                    <th>Cantidad</th>
                    <th class="d-none d-md-table-cell">Precio</th>
                    <th class="text-end">Subtotal</th>
                </tr>
<?php
    while ($row = mysqli_fetch_array($detalle)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["titulo"]) . " <small class='artista-carrito'>" . htmlspecialchars($row["artista"]) . "<span class='d-md-none'> · " . $row["formato"] . "</span></small></td>";
        echo "<td class='d-none d-md-table-cell'>" . $row["formato"] . "</td>";
        echo "<td>" . $row["cantidad"] . "</td>";
        echo "<td class='d-none d-md-table-cell'>$" . number_format($row["precio_unitario"], 2) . "</td>";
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
