<?php
session_start();
include "includes/conexion.php";

$aviso = "";
if (isset($_SESSION["aviso_carrito"])) {
    $aviso = $_SESSION["aviso_carrito"];
    unset($_SESSION["aviso_carrito"]);
}

$filas = array();
if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) {
    $ids = implode(",", array_map("intval", array_keys($_SESSION["carrito"])));
    $sql = "SELECT e.id, e.formato, e.precio, e.existencias, a.titulo, a.portada, ar.nombre AS artista
        FROM ediciones e
        JOIN albumes a ON a.id = e.album_id
        JOIN artistas ar ON ar.id = a.artista_id
        WHERE e.id IN ($ids)
        ORDER BY ar.nombre, a.titulo;";
    $resultado = mysqli_query($con, $sql);
    $carrito = array();
    while ($row = mysqli_fetch_array($resultado)) {
        $filas[] = $row;
        $carrito[$row["id"]] = $_SESSION["carrito"][$row["id"]];
    }
    $_SESSION["carrito"] = $carrito;
}
mysqli_close($con);

$pagina = "carrito";
$titulo = "Carrito";
$subtitulo = "Los discos que vas a comprar";
include "includes/encabezado.php";
?>
        <section class="container px-4 px-lg-5 py-5">
<?php
if ($aviso != "") {
    echo "<p class='aviso'>" . $aviso . "</p>";
}

if (count($filas) == 0) {
?>
            <div class="vacio">
                <p>Tu carrito está vacío. Agrega discos desde el catálogo.</p>
                <a class="btn btn-tienda mt-2" href="catalogo.php">Ir al catálogo</a>
            </div>
<?php
} else {
?>
            <div class="table-responsive">
            <table class="table tabla-tienda align-middle">
                <tr>
                    <th class="d-none d-md-table-cell"></th>
                    <th>Disco</th>
                    <th class="d-none d-md-table-cell">Formato</th>
                    <th class="d-none d-md-table-cell">Precio</th>
                    <th>Cantidad</th>
                    <th class="text-end">Subtotal</th>
                    <th></th>
                </tr>
<?php
    $total = 0;
    foreach ($filas as $row) {
        $cantidad = $_SESSION["carrito"][$row["id"]];
        $subtotal = $cantidad * $row["precio"];
        $total = $total + $subtotal;
?>
                <tr>
                    <td class="d-none d-md-table-cell"><img class="mini-portada" src="img/discos/<?php echo $row["portada"]; ?>" alt="" /></td>
                    <td><?php echo htmlspecialchars($row["titulo"]); ?><br /><small class="artista-carrito"><?php echo htmlspecialchars($row["artista"]); ?><span class="d-md-none"> · <?php echo $row["formato"]; ?></span></small></td>
                    <td class="d-none d-md-table-cell"><?php echo $row["formato"]; ?></td>
                    <td class="d-none d-md-table-cell">$<?php echo number_format($row["precio"], 2); ?></td>
                    <td>
                        <form class="d-flex flex-wrap gap-2" action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="cambiar" />
                            <input type="hidden" name="edicion_id" value="<?php echo $row["id"]; ?>" />
                            <input class="form-control form-control-sm cantidad" type="number" name="cantidad" value="<?php echo $cantidad; ?>" min="0" max="<?php echo $row["existencias"]; ?>" />
                            <button class="btn btn-tienda btn-sm" type="submit" title="Actualizar"><i class="bi-arrow-repeat"></i><span class="d-none d-md-inline"> Actualizar</span></button>
                        </form>
                    </td>
                    <td class="text-end">$<?php echo number_format($subtotal, 2); ?></td>
                    <td class="text-end">
                        <form action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="quitar" />
                            <input type="hidden" name="edicion_id" value="<?php echo $row["id"]; ?>" />
                            <button class="btn btn-tienda btn-sm" type="submit" title="Quitar"><i class="bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
<?php
    }
?>
                <tr>
                    <td colspan="3" class="d-none d-md-table-cell"></td>
                    <td colspan="2" class="text-end"><strong>Total</strong></td>
                    <td class="text-end total-carrito">$<?php echo number_format($total, 2); ?></td>
                    <td></td>
                </tr>
            </table>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-tienda" href="catalogo.php">Seguir comprando</a>
                <form action="carrito_accion.php" method="post">
                    <input type="hidden" name="accion" value="vaciar" />
                    <button class="btn btn-tienda" type="submit">Vaciar carrito</button>
                </form>
<?php
    if (isset($_SESSION["usuario_id"])) {
?>
                <form class="ms-auto" action="comprar.php" method="post">
                    <button class="btn btn-precio" type="submit">Finalizar compra</button>
                </form>
<?php
    } else {
?>
                <a class="btn btn-precio ms-auto" href="cuenta.php">Inicia sesión para comprar</a>
<?php
    }
?>
            </div>
<?php
}
?>
        </section>
<?php include "includes/pie.php"; ?>
