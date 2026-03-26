<?php
include("conexion.php");
require_once __DIR__ . "/controllers/FotoController.php";

if (isset($_FILES['foto'])) {

    $file = $_FILES['foto'];

    if ($file['name'] == "") {
        die("Archivo vacío");
    }

    $permitidos = ["image/jpeg", "image/png", "image/webp"];

    if (!in_array($file['type'], $permitidos)) {
        die("Formato no permitido");
    }

    $nombre = uniqid() . "_" . basename($file['name']);
    $ruta = "uploads/" . $nombre;

    if (move_uploaded_file($file['tmp_name'], $ruta)) {
        FotoController::guardar($conexion, $ruta);
    }

    header("Location: galeria.php");
}
