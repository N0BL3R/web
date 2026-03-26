<?php
include("models/Post.php");

class PostController {

    public static function listar($conexion){
        return Post::obtener($conexion);
    }

    public static function guardar($conexion, $titulo, $contenido){
        return Post::crear($conexion, $titulo, $contenido);
    }
}