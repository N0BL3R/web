<?php 
include("conexion.php");
require_once __DIR__ . "/controllers/PostController.php";

$posts = PostController::listar($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Foro</title>

<style>
body { margin:0; font-family:Arial; background:#0b0b0b; color:#fff; }
header { background:#1a1a1a; padding:15px; text-align:center; }
nav { display:flex; justify-content:center; gap:10px; }
nav a { color:#00d9ff; text-decoration:none; border:1px solid #00d9ff; padding:6px 12px; border-radius:6px; }
nav a:hover { background:#00d9ff; color:#000; }

section { padding:25px; }
.container { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }

.card { border:1px solid #fff; border-radius:12px; padding:15px; background:#111; }

input, textarea {
    width:100%;
    margin:5px 0;
    padding:8px;
    border-radius:6px;
    border:none;
}

button { background:#00d9ff; border:none; padding:8px; border-radius:6px; cursor:pointer; }

.post {
    border-top:1px solid #444;
    margin-top:10px;
    padding-top:10px;
}
</style>
</head>

<body>

<header>
    <h1>Plataforma de Consumo Responsable</h1>
    <nav>
        <a href="index.html">Inicio</a>
        <a href="galeria.php">Galería</a>
    </nav>
</header>

<section>
<div class="container">
<div class="card">

<h2>Foro comunitario</h2>

<form action="publicar_post.php" method="POST">
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="contenido" placeholder="Mensaje" required></textarea>
    <button type="submit">Publicar</button>
</form>

<?php include(__DIR__ . "/views/foro_view.php"); ?>

</div>
</div>
</section>

</body>
</html>