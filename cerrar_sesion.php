<?php

//Inicializar la sesion
session_start();

//se reescribe la sesion a un arreglo vacio para luego destruirla
$_SESSION[''];

//Destruimos la sesion
session_destroy();

//Redireccionamos el usuario a la vista principal
header('Location: /');

