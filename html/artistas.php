<?php
session_start();
include "includes/conexion.php";

$id = 0;
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
}

$resultado = mysqli_query($con, "SELECT * FROM artistas WHERE id=$id;");
$artista = mysqli_fetch_array($resultado);

$discos = null;
if ($artista) {
    $sql = "SELECT a.id, a.titulo, a.anio, a.portada, ar.nombre AS artista,
            MIN(e.precio) AS precio,
            GROUP_CONCAT(e.formato ORDER BY e.formato SEPARATOR ' · ') AS formatos
        FROM albumes a
        JOIN artistas ar ON ar.id = a.artista_id
        JOIN ediciones e ON e.album_id = a.id
        WHERE a.artista_id = $id
        GROUP BY a.id
        ORDER BY a.anio;";
    $discos = mysqli_query($con, $sql);
}

$lista = mysqli_query($con, "SELECT ar.id, ar.nombre, COUNT(DISTINCT a.id) AS total
    FROM artistas ar
    JOIN albumes a ON a.artista_id = ar.id
    JOIN ediciones e ON e.album_id = a.id
    GROUP BY ar.id
    ORDER BY ar.nombre;");

$pagina = "artistas";
if ($artista) {
    $titulo = htmlspecialchars($artista["nombre"]);
    $subtitulo = $artista["pais"] . " · " . mysqli_num_rows($discos) . " discos";
} else {
    $titulo = "Artistas";
    $subtitulo = "Busca discos por artista";
}
include "includes/encabezado.php";
?>
        <section class="py-5">
            <div class="container px-4 px-lg-5">
                <div class="lista-filtros mb-5">
<?php
while ($row = mysqli_fetch_array($lista)) {
    $clase = "btn btn-tienda btn-sm";
    if ($row["id"] == $id) {
        $clase = "btn btn-precio btn-sm";
    }
    echo "<a class='$clase' href='artistas.php?id=" . $row["id"] . "'>" . htmlspecialchars($row["nombre"]) . " (" . $row["total"] . ")</a>";
}
?>
                </div>
<?php
if ($artista) {
    include "includes/rejilla_discos.php";
} else {
    echo "<p class='texto-suave'>Elige un artista para ver sus discos.</p>";
}
mysqli_close($con);
?>
            </div>
        </section>
<?php include "includes/pie.php"; ?>
