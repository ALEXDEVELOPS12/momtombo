<?php 

require 'includes/config/database.php';
$db = conectarDB();

$errores = [];

if($_SERVER['REQUEST_METHOD'] === 'POST' ){

    $user_name = mysqli_real_escape_string($db, $_POST['user_name']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if(empty($errores)){

        $query = "SELECT * FROM usuarios WHERE user_name = '{$user_name}', password = '{$password}'";
        $resultado = mysqli_query($db, $query);

        if( $resultado -> num_rows ){

            $usuario = mysqli_fetch_assoc($resultado);

            $auth = password_verify($password, $usuario['password']);


        }else {
            $errores[] = "No existe";
        }

    }

}

require 'includes/funciones.php';
incluirTemplate('header');

?>


    <main class="contenedor seccion">
        <h1>Iniciar sesion</h1>

        <form method="POST" action="">
            <div class="mb-3 mt-3">
                <label for="user_name" class="form-label">User Name:</label>
                <input type="user_name" class="form-control" id="user_name" placeholder="Enter user" name="user_name" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required>
            </div>
            <button type="submit" class="boton boton-verde rounded">Login</button>
        </form>


    </main>

    <?php 
   
    incluirTemplate('footer');
   
   ?>