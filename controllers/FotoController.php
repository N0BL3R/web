<?php
include("models/Foto.php");

class FotoController {

    public static function listar($conexion){
        return Foto::obtener($conexion);
    }

    public static function guardar($conexion, $ruta){
        return Foto::guardar($conexion, $ruta);
    }
}