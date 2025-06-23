<?php

require 'app.php';

function incluirTemplate($nombre, $inicio = false ){
    include TEMPLATES_URL . "/{$nombre}.php";
    
}

function estaAuth() : bool {
    session_start();
    $auth = $_SESSION['login'];

    if($auth){
        return true;
    }else{
        return false;
    }



 
}