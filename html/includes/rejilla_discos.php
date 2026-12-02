                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4">
<?php
while ($row = mysqli_fetch_array($discos)) {
?>
                    <div class="col">
                        <div class="disco">
                            <a class="funda d-block" href="disco.php?id=<?php echo $row["id"]; ?>">
                                <img class="vinilo" src="img/vinilo.png" alt="" />
                                <img class="portada" src="img/discos/<?php echo $row["portada"]; ?>" alt="Portada de <?php echo htmlspecialchars($row["titulo"]); ?>" />
                                <span class="precio">$<?php echo number_format($row["precio"], 0); ?></span>
                            </a>
                            <h3><?php echo htmlspecialchars($row["titulo"]); ?></h3>
                            <p class="artista"><?php echo htmlspecialchars($row["artista"]); ?> · <?php echo $row["anio"]; ?></p>
                            <p class="formato"><?php echo $row["formatos"]; ?></p>
                            <a class="btn btn-tienda btn-sm" href="disco.php?id=<?php echo $row["id"]; ?>">Ver disco</a>
                        </div>
                    </div>
<?php
}
?>
                </div>
