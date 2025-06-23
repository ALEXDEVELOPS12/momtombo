<?php

//Importando la conexion
require 'includes/config/database.php';
$db = conectarDB();

//Crear un email y password para el user admin
$user_name = "usuarioTest1";
$password = "Admin";

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

//Query para crear el user
$query = "INSERT INTO usuarios (user_name, password) VALUES ('{$user_name}', '{$passwordHash}')";

//agregarlos a la base de datos
mysqli_query($db, $query);



?>