<?php

function conectarDB() : mysqli{

    $db = mysqli_connect('localhost', 'root', '', 'momotomborealstate_rent');

    if(!$db){
        echo "No se logro conectar";
        exit;
    }

    mysqli_set_charset($db, 'utf8mb4');

    return $db;

}