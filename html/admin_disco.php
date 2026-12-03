<?php
session_start();
include "includes/solo_admin.php";
include "includes/conexion.php";

$formatos = array("Vinilo", "CD", "Casete");

$id = 0;
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
}

$error = "";
$tituloDisco = "";
$artista = "";
$generoId = 0;
$anio = "";
$portada = "";
$venta = array();
$precio = array();
$existencias = array();
foreach ($formatos as $f) {
    $venta[$f] = false;
    $precio[$f] = "";
    $existencias[$f] = "";
}

if ($id > 0) {
    $resultado = mysqli_query($con, "SELECT a.*, ar.nombre AS artista FROM albumes a JOIN artistas ar ON ar.id = a.artista_id WHERE a.id = $id;");
    $disco = mysqli_fetch_array($resultado);
    if (!$disco) {
        mysqli_close($con);
        header("Location: admin.php");
        exit();
    }
    $tituloDisco = $disco["titulo"];
    $artista = $disco["artista"];
    $generoId = $disco["genero_principal_id"];
    $anio = $disco["anio"];
    $portada = $disco["portada"];

    $resultado = mysqli_query($con, "SELECT * FROM ediciones WHERE album_id = $id;");
    while ($row = mysqli_fetch_array($resultado)) {
        $venta[$row["formato"]] = true;
        $precio[$row["formato"]] = $row["precio"];
        $existencias[$row["formato"]] = $row["existencias"];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tituloDisco = trim($_POST["titulo"]);
    $artista = trim($_POST["artista"]);
    $generoId = intval($_POST["genero"]);
    $anio = intval($_POST["anio"]);

    $alguna = false;
    foreach ($formatos as $f) {
        $venta[$f] = isset($_POST["venta_" . $f]);
        $precio[$f] = $_POST["precio_" . $f];
        $existencias[$f] = $_POST["existencias_" . $f];
        if ($venta[$f]) {
            $alguna = true;
            if (floatval($precio[$f]) <= 0 || $existencias[$f] === "" || intval($existencias[$f]) < 0) {
                $error = "Pon un precio mayor a 0 y existencias de 0 o más en cada formato a la venta.";
            }
        }
    }

    $errorArchivo = 4;
    if (isset($_FILES["portada"])) {
        $errorArchivo = $_FILES["portada"]["error"];
    }
    $hayArchivo = $errorArchivo == 0;
    $extension = "";
    if ($hayArchivo) {
        $extension = strtolower(pathinfo($_FILES["portada"]["name"], PATHINFO_EXTENSION));
        if ($extension == "jpeg") {
            $extension = "jpg";
        }
    }

    if ($tituloDisco == "" || $artista == "") {
        $error = "El título y el artista son obligatorios.";
    } elseif ($anio < 1900 || $anio > 2100) {
        $error = "Escribe un año válido.";
    } elseif ($generoId == 0) {
        $error = "Elige un género.";
    } elseif (!$alguna) {
        $error = "Pon a la venta al menos un formato.";
    } elseif ($errorArchivo == 1 || $errorArchivo == 2) {
        $error = "La portada pesa más de 10 MB. Usa una imagen más ligera.";
    } elseif ($errorArchivo != 0 && $errorArchivo != 4) {
        $error = "No se pudo subir la portada. Intenta de nuevo.";
    } elseif ($id == 0 && !$hayArchivo) {
        $error = "Sube la portada del disco.";
    } elseif ($hayArchivo && !in_array($extension, array("jpg", "png", "webp"))) {
        $error = "La portada debe ser JPG, PNG o WEBP.";
    }

    if ($error == "") {
        $artistaBD = mysqli_real_escape_string($con, $artista);
        $tituloBD = mysqli_real_escape_string($con, $tituloDisco);

        $resultado = mysqli_query($con, "SELECT id FROM artistas WHERE nombre = '$artistaBD';");
        $row = mysqli_fetch_array($resultado);
        if ($row) {
            $artistaId = $row["id"];
        } else {
            mysqli_query($con, "INSERT INTO artistas (nombre) VALUES ('$artistaBD');");
            $artistaId = mysqli_insert_id($con);
        }

        if ($id == 0) {
            mysqli_query($con, "INSERT INTO albumes (titulo, artista_id, genero_principal_id, anio, portada) VALUES ('$tituloBD', $artistaId, $generoId, $anio, '');");
            $id = mysqli_insert_id($con);
            $mensaje = "Agregaste «" . htmlspecialchars($tituloDisco) . "» al catálogo.";
        } else {
            mysqli_query($con, "UPDATE albumes SET titulo = '$tituloBD', artista_id = $artistaId, genero_principal_id = $generoId, anio = $anio WHERE id = $id;");
            $mensaje = "Guardaste los cambios de «" . htmlspecialchars($tituloDisco) . "».";
        }

        if ($hayArchivo) {
            if ($portada != "" && file_exists("img/discos/" . $portada)) {
                unlink("img/discos/" . $portada);
            }
            $portada = $id . "." . $extension;
            move_uploaded_file($_FILES["portada"]["tmp_name"], "img/discos/" . $portada);
            mysqli_query($con, "UPDATE albumes SET portada = '$portada' WHERE id = $id;");
        }

        foreach ($formatos as $f) {
            $resultado = mysqli_query($con, "SELECT id FROM ediciones WHERE album_id = $id AND formato = '$f';");
            $edicion = mysqli_fetch_array($resultado);

            if ($venta[$f]) {
                $p = floatval($precio[$f]);
                $e = intval($existencias[$f]);
                if ($edicion) {
                    mysqli_query($con, "UPDATE ediciones SET precio = $p, existencias = $e WHERE id = " . $edicion["id"] . ";");
                } else {
                    mysqli_query($con, "INSERT INTO ediciones (album_id, formato, precio, existencias) VALUES ($id, '$f', $p, $e);");
                }
            } elseif ($edicion) {
                $resultado = mysqli_query($con, "SELECT COUNT(*) AS vendidos FROM detalle_pedido WHERE edicion_id = " . $edicion["id"] . ";");
                $row = mysqli_fetch_array($resultado);
                if ($row["vendidos"] > 0) {
                    mysqli_query($con, "UPDATE ediciones SET existencias = 0 WHERE id = " . $edicion["id"] . ";");
                    $mensaje = $mensaje . " La edición en " . $f . " ya tiene pedidos, así que solo se dejó en 0 existencias.";
                } else {
                    mysqli_query($con, "DELETE FROM ediciones WHERE id = " . $edicion["id"] . ";");
                }
            }
        }

        $_SESSION["aviso_admin"] = $mensaje;
        mysqli_close($con);
        header("Location: admin.php");
        exit();
    }
}

$generos = mysqli_query($con, "SELECT * FROM generos ORDER BY nombre;");
$artistas = mysqli_query($con, "SELECT nombre FROM artistas ORDER BY nombre;");

$pagina = "admin";
if ($id > 0) {
    $titulo = "Editar disco";
    $subtitulo = htmlspecialchars($tituloDisco);
} else {
    $titulo = "Agregar disco";
    $subtitulo = "Un disco nuevo para el catálogo";
}
include "includes/encabezado.php";
?>
        <section class="container px-4 px-lg-5">
            <div class="caja-form ancha">
<?php
if ($error != "") {
    echo "<p class='aviso error'>" . $error . "</p>";
}
?>
                <form action="admin_disco.php<?php if ($id > 0) echo "?id=" . $id; ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="titulo">Título</label>
                            <input class="form-control" type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($tituloDisco); ?>" required />
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="anio">Año</label>
                            <input class="form-control" type="number" id="anio" name="anio" min="1900" max="2100" value="<?php echo $anio; ?>" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="artista">Artista</label>
                            <input class="form-control" type="text" id="artista" name="artista" list="lista-artistas" value="<?php echo htmlspecialchars($artista); ?>" required />
                            <datalist id="lista-artistas">
<?php
while ($row = mysqli_fetch_array($artistas)) {
    echo "<option value='" . htmlspecialchars($row["nombre"], ENT_QUOTES) . "'>";
}
?>
                            </datalist>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="genero">Género</label>
                            <select class="form-select" id="genero" name="genero" required>
                                <option value="">Elige uno</option>
<?php
while ($row = mysqli_fetch_array($generos)) {
    $sel = "";
    if ($row["id"] == $generoId) {
        $sel = " selected";
    }
    echo "<option value='" . $row["id"] . "'$sel>" . htmlspecialchars($row["nombre"]) . "</option>";
}
mysqli_close($con);
?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="portada">Portada (JPG, PNG o WEBP, máximo 10 MB)<?php if ($id > 0) echo ". Déjala vacía para conservar la actual."; ?></label>
<?php
if ($portada != "") {
    echo "<div class='mb-2'><img class='mini-portada' src='img/discos/" . $portada . "' alt='' /></div>";
}
?>
                        <input class="form-control" type="file" id="portada" name="portada" accept=".jpg,.jpeg,.png,.webp" <?php if ($id == 0) echo "required"; ?> />
                    </div>
                    <h2 class="titulo-seccion">Inventario</h2>
                    <div class="table-responsive">
                    <table class="table tabla-tienda align-middle">
                        <tr>
                            <th>A la venta</th>
                            <th>Formato</th>
                            <th>Precio</th>
                            <th>Existencias</th>
                        </tr>
<?php
foreach ($formatos as $f) {
?>
                        <tr>
                            <td><input class="form-check-input" type="checkbox" id="venta_<?php echo $f; ?>" name="venta_<?php echo $f; ?>" <?php if ($venta[$f]) echo "checked"; ?> /></td>
                            <td><label for="venta_<?php echo $f; ?>"><?php echo $f; ?></label></td>
                            <td><input class="form-control form-control-sm" type="number" name="precio_<?php echo $f; ?>" min="0" step="0.01" value="<?php echo $precio[$f]; ?>" /></td>
                            <td><input class="form-control form-control-sm" type="number" name="existencias_<?php echo $f; ?>" min="0" value="<?php echo $existencias[$f]; ?>" /></td>
                        </tr>
<?php
}
?>
                    </table>
                    </div>
                    <button class="btn btn-precio" type="submit">Guardar</button>
                    <a class="btn btn-tienda ms-2" href="admin.php">Cancelar</a>
                </form>
            </div>
        </section>
<?php include "includes/pie.php"; ?>
