<?php

//Importando la conexion
require 'includes/config/database.php';
$db = conectarDB();

//Crear un email y password para el user admin
$user_name = "usuarioTest1";
$password = "inside042025";

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

var_dump($passwordHash);

//Query para crear el user
$query = "INSERT INTO usuarios (user_name, password) VALUES ('{$user_name}', '{$password}')";

mysqli_query($db, $query);

//agregarlos a la base de datos

?>