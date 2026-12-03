<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?php echo $titulo; ?> - Tienda de Discos</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@800&family=Karla:wght@400;700&display=swap" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/tienda.css?v=8" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg navbar-dark barra">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.php"><i class="bi-vinyl-fill me-1"></i>Tienda de Discos</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menú"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link <?php if ($pagina == "inicio") echo "active"; ?>" href="index.php">Inicio</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php if ($pagina == "catalogo" || $pagina == "generos" || $pagina == "artistas") echo "active"; ?>" id="menuCatalogo" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Catálogo</a>
                            <ul class="dropdown-menu" aria-labelledby="menuCatalogo">
                                <li><a class="dropdown-item" href="catalogo.php">Todos los discos</a></li>
                                <li><a class="dropdown-item" href="generos.php">Géneros</a></li>
                                <li><a class="dropdown-item" href="artistas.php">Artistas</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link <?php if ($pagina == "acerca") echo "active"; ?>" href="acerca.php">Acerca de</a></li>
                    </ul>
                    <div class="d-flex">
<?php
if (isset($_SESSION["usuario_id"])) {
?>
                        <div class="dropdown me-2">
                            <a class="btn btn-tienda dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi-person-fill me-1"></i>
                                <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="cuenta.php">Mi cuenta</a></li>
                                <li><a class="dropdown-item" href="pedidos.php">Mis pedidos</a></li>
<?php
    if (isset($_SESSION["es_admin"]) && $_SESSION["es_admin"] == 1) {
?>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="admin.php">Administración</a></li>
                                <li><a class="dropdown-item" href="admin_pedidos.php">Historial de pedidos</a></li>
<?php
    }
?>
                                <li><a class="dropdown-item" href="salir.php">Cerrar sesión</a></li>
                            </ul>
                        </div>
<?php
} else {
?>
                        <a class="btn btn-tienda me-2" href="cuenta.php">
                            <i class="bi-person-fill me-1"></i>
                            Iniciar sesión
                        </a>
<?php
}
?>
                        <a class="btn btn-tienda" href="carrito.php">
                            <i class="bi-cart-fill me-1"></i>
                            Carrito
                            <span class="badge ms-1 rounded-pill" style="background-color: #f2c230; color: #2b211b;"><?php
$enCarrito = 0;
if (isset($_SESSION["carrito"])) {
    $enCarrito = array_sum($_SESSION["carrito"]);
}
echo $enCarrito;
?></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
<?php
if ($pagina != "inicio") {
?>
        <header class="encabezado">
            <div class="container px-4 px-lg-5">
                <h1><?php echo $titulo; ?></h1>
                <p><?php echo $subtitulo; ?></p>
            </div>
        </header>
<?php
}
?>
