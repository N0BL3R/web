<?php
class Post {
    public static function obtener($conexion){
        return $conexion->query("SELECT * FROM posts ORDER BY id DESC");
    }

    public static function crear($conexion, $titulo, $contenido){
        $stmt = $conexion->prepare("INSERT INTO posts(titulo,contenido) VALUES(?,?)");
        $stmt->bind_param("ss",$titulo,$contenido);
        return $stmt->execute();
    }
}