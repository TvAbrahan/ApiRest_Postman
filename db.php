<?php

$conexion = new mysqli(
    "localhost",
    "root",
    "demo",
    "api_jwt"
);

if($conexion->connect_error){
    die("Error de conexión: " . $conexion->connect_error);
}