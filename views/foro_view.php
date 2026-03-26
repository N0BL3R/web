<?php while ($row = $posts->fetch_assoc()) { ?>
    <div class="post">
        <strong><?= htmlspecialchars($row['titulo']) ?></strong>
        <p><?= htmlspecialchars($row['contenido']) ?></p>
    </div>
<?php } ?>