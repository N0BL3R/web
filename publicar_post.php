<?php
include("conexion.php");
require_once __DIR__ . "/controllers/PostController.php";

$titulo = trim($_POST['titulo']);
$contenido = trim($_POST['contenido']);

if($titulo == "" || $contenido == ""){
    die("Campos vacíos");
}

if(strlen($titulo) < 3){
    die("Título muy corto");
}

PostController::guardar($conexion, $titulo, $contenido);

header("Location: foro.php");