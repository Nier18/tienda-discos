<?php
session_start();
include "includes/conexion.php";

$sql = "SELECT a.id, a.titulo, a.anio, a.portada, ar.nombre AS artista,
        MIN(e.precio) AS precio,
        GROUP_CONCAT(e.formato ORDER BY e.formato SEPARATOR ' · ') AS formatos
    FROM albumes a
    JOIN artistas ar ON ar.id = a.artista_id
    JOIN ediciones e ON e.album_id = a.id
    GROUP BY a.id
    ORDER BY ar.nombre, a.anio;";
$resultado = mysqli_query($con, $sql);

$pagina = "catalogo";
$titulo = "Catálogo";
$subtitulo = mysqli_num_rows($resultado) . " discos en vinilo, CD y casete";
include "includes/encabezado.php";
?>
        <section class="py-5">
            <div class="container px-4 px-lg-5">
<?php
$discos = $resultado;
include "includes/rejilla_discos.php";
mysqli_close($con);
?>
            </div>
        </section>
<?php include "includes/pie.php"; ?>
