<?php

function conectarDB() : mysqli{

    $db = mysqli_connect('localhost', 'root', '', 'momotomborealstate_rent');

    if(!$db){
        echo "No se logro conectar";
        exit;
    }

    return $db;

}