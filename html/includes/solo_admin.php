<?php
if (!isset($_SESSION["es_admin"]) || $_SESSION["es_admin"] != 1) {
    header("Location: index.php");
    exit();
}
?>
