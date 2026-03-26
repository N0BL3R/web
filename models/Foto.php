<?php
class Foto {
    public static function obtener($conexion){
        return $conexion->query("SELECT * FROM fotos ORDER BY id DESC");
    }

    public static function guardar($conexion, $ruta){
        $stmt = $conexion->prepare("INSERT INTO fotos(ruta) VALUES(?)");
        $stmt->bind_param("s",$ruta);
        return $stmt->execute();
    }
}