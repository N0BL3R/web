<?php while ($row = $fotos->fetch_assoc()) { ?>
    <img src="<?= $row['ruta'] ?>">
<?php } ?>