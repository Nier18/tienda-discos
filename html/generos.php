<?php
session_start();
include "includes/conexion.php";

$id = 0;
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
}

$resultado = mysqli_query($con, "SELECT * FROM generos WHERE id=$id;");
$genero = mysqli_fetch_array($resultado);

$discos = null;
if ($genero) {
    $sql = "SELECT a.id, a.titulo, a.anio, a.portada, ar.nombre AS artista,
            MIN(e.precio) AS precio,
            GROUP_CONCAT(e.formato ORDER BY e.formato SEPARATOR ' · ') AS formatos
        FROM albumes a
        JOIN artistas ar ON ar.id = a.artista_id
        JOIN ediciones e ON e.album_id = a.id
        WHERE a.genero_principal_id = $id
            OR a.id IN (SELECT album_id FROM generos_secundarios WHERE genero_id = $id)
        GROUP BY a.id
        ORDER BY ar.nombre, a.anio;";
    $discos = mysqli_query($con, $sql);
}

$lista = mysqli_query($con, "SELECT g.id, g.nombre, COUNT(DISTINCT a.id) AS total
    FROM generos g
    LEFT JOIN albumes a ON a.genero_principal_id = g.id
        OR a.id IN (SELECT album_id FROM generos_secundarios WHERE genero_id = g.id)
    GROUP BY g.id
    ORDER BY g.nombre;");

$pagina = "generos";
if ($genero) {
    $titulo = htmlspecialchars($genero["nombre"]);
    $subtitulo = mysqli_num_rows($discos) . " discos de este género";
} else {
    $titulo = "Géneros";
    $subtitulo = "Rock, jazz, electrónica y más";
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
    echo "<a class='$clase' href='generos.php?id=" . $row["id"] . "'>" . htmlspecialchars($row["nombre"]) . " (" . $row["total"] . ")</a>";
}
?>
                </div>
<?php
if ($genero) {
    include "includes/rejilla_discos.php";
} else {
    echo "<p class='texto-suave'>Elige un género para ver sus discos.</p>";
}
mysqli_close($con);
?>
            </div>
        </section>
<?php include "includes/pie.php"; ?>
