<?php
session_start();
include "includes/solo_admin.php";
include "includes/conexion.php";

$aviso = "";
if (isset($_SESSION["aviso_admin"])) {
    $aviso = $_SESSION["aviso_admin"];
    unset($_SESSION["aviso_admin"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $id = intval($_POST["eliminar"]);
    $resultado = mysqli_query($con, "SELECT COUNT(*) AS vendidos FROM detalle_pedido d JOIN ediciones e ON e.id = d.edicion_id WHERE e.album_id = $id;");
    $row = mysqli_fetch_array($resultado);

    if ($row["vendidos"] > 0) {
        $_SESSION["aviso_admin"] = "Ese disco ya aparece en pedidos y no se puede eliminar. Deja sus existencias en 0 para que ya no se venda.";
    } else {
        $resultado = mysqli_query($con, "SELECT titulo, portada FROM albumes WHERE id = $id;");
        $disco = mysqli_fetch_array($resultado);
        if ($disco) {
            mysqli_query($con, "DELETE FROM albumes WHERE id = $id;");
            if ($disco["portada"] != "" && file_exists("img/discos/" . $disco["portada"])) {
                unlink("img/discos/" . $disco["portada"]);
            }
            $_SESSION["aviso_admin"] = "Eliminaste «" . htmlspecialchars($disco["titulo"]) . "» del catálogo.";
        }
    }
    mysqli_close($con);
    header("Location: admin.php");
    exit();
}

$sql = "SELECT a.id, a.titulo, a.anio, a.portada, ar.nombre AS artista
    FROM albumes a
    JOIN artistas ar ON ar.id = a.artista_id
    ORDER BY ar.nombre, a.anio;";
$discos = mysqli_query($con, $sql);

$pagina = "admin";
$titulo = "Administración";
$subtitulo = mysqli_num_rows($discos) . " discos en el catálogo";
include "includes/encabezado.php";
?>
        <section class="container px-4 px-lg-5 py-5">
<?php
if ($aviso != "") {
    echo "<p class='aviso'>" . $aviso . "</p>";
}
?>
            <a class="btn btn-precio mb-4 me-2" href="admin_disco.php"><i class="bi-plus-lg me-1"></i>Agregar disco</a>
            <a class="btn btn-tienda mb-4" href="admin_pedidos.php"><i class="bi-receipt me-1"></i>Historial de pedidos</a>
            <div class="table-responsive">
            <table class="table tabla-tienda align-middle">
                <tr>
                    <th class="d-none d-md-table-cell"></th>
                    <th>Disco</th>
                    <th class="d-none d-md-table-cell">Año</th>
                    <th>Inventario</th>
                    <th></th>
                </tr>
<?php
while ($row = mysqli_fetch_array($discos)) {
    $ediciones = mysqli_query($con, "SELECT formato, precio, existencias FROM ediciones WHERE album_id = " . $row["id"] . " ORDER BY formato;");
?>
                <tr>
                    <td class="d-none d-md-table-cell"><img class="mini-portada" src="img/discos/<?php echo $row["portada"]; ?>" alt="" /></td>
                    <td><?php echo htmlspecialchars($row["titulo"]); ?><br /><small class="artista-carrito"><?php echo htmlspecialchars($row["artista"]); ?></small></td>
                    <td class="d-none d-md-table-cell"><?php echo $row["anio"]; ?></td>
                    <td>
<?php
    if (mysqli_num_rows($ediciones) == 0) {
        echo "<small class='artista-carrito'>Sin ediciones</small>";
    }
    while ($e = mysqli_fetch_array($ediciones)) {
        $clase = "";
        if ($e["existencias"] == 0) {
            $clase = " class='agotado'";
        }
        echo "<small$clase>" . $e["formato"] . ": " . $e["existencias"] . " · $" . number_format($e["precio"], 2) . "</small><br />";
    }
?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-tienda btn-sm" href="admin_disco.php?id=<?php echo $row["id"]; ?>" title="Editar"><i class="bi-pencil-fill"></i></a>
                        <form class="d-inline" action="admin.php" method="post" onsubmit="return confirm('¿Eliminar este disco del catálogo?');">
                            <input type="hidden" name="eliminar" value="<?php echo $row["id"]; ?>" />
                            <button class="btn btn-tienda btn-sm" type="submit" title="Eliminar"><i class="bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
<?php
}
mysqli_close($con);
?>
            </table>
            </div>
        </section>
<?php include "includes/pie.php"; ?>
