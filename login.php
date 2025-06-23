<?php 

require 'includes/config/database.php';
$db = conectarDB();

$errores = [];

if($_SERVER['REQUEST_METHOD'] === 'POST' ){

    $user_name = mysqli_real_escape_string($db, $_POST['user_name']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if(empty($errores)){

        $query = "SELECT * FROM usuarios WHERE user_name = '{$user_name}'";
        $resultado = mysqli_query($db, $query);

        if( $resultado -> num_rows ){

            $usuario = mysqli_fetch_assoc($resultado);

            $auth = password_verify($password, $usuario['password']);

            if($auth){

                session_start();

                $_SESSION['usuario'] = $usuario['user_name'];
                $_SESSION['login'] = true;

                header('Location: /admin');

            }
        }
    }

}

require 'includes/funciones.php';
incluirTemplate('header');

?>


    <main class="contenedor seccion">
        <section class="vh-100 gradient-custom">
            <form method="POST" class="formulario">
                <div class="container py-5 h-100">
                    <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                        <div class="card bg-secondary text-white" style="border-radius: 1rem;">
                        <div class="card-body p-5 text-center">

                            <div class="mb-md-5 mt-md-4 pb-5">

                            <h2 class="fw-bold mb-2 text-uppercase">Iniciar sesion</h2>

                            <div data-mdb-input-init class="form-outline form-white mb-4">
                                <label class="form-label" for="user_name">Nombre de usuario</label>
                                <input type="text" id="user_name" name="user_name" placeholder="Nombre de usuario" class="form-control form-control-lg" required />
                            </div>

                            <div data-mdb-input-init class="form-outline form-white mb-4">
                                 <label class="form-label" for="password">Contraseña</label>
                                <input type="password" id="password" name="password" placeholder="Contraseña" class="form-control form-control-lg" required />
                            </div>

                            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-light btn-lg px-5" type="submit">Ingresar</button>

                            </div>

                        </div>
                        </div>
                    </div>
                    </div>
                </div>
            </form>
        </section>
    </main>

    <?php 
   
    incluirTemplate('footer');
   
   ?>