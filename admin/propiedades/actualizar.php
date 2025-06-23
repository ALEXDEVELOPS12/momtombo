<?php 

require '../../includes/funciones.php';
$auth = estaAuth();

if(!$auth){
    header('Location: /');
}

//Caputrando el ID por el cual esta representada la propiedad que se quiere editar y que sea valido
$id = $_GET['id'];
$id =filter_var($id, FILTER_VALIDATE_INT);

//Validando que realmente se este capturando el id de un registro para actualizar de lo contrario regresara al index sin hacer ningun cambio
if(!$id) {
    header('Location: /admin');
}

require '../../includes/config/database.php';

$db = conectarDB();

//obtener datos de la propiedad
$consulta = "SELECT * FROM propiedades WHERE id = {$id}";
$resultado = mysqli_query($db, $consulta);
$propiedad = mysqli_fetch_assoc($resultado);


//Consulta para traer los vendedores desde la db y cargarlos en el select del formulario
$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);

//Mensajes de error
$errores = [];

    $nombre_propiedad = $propiedad['nombre_propiedad'];
    $precio = $propiedad['precio'];
    $descripcion = $propiedad['descripcion'];
    $habitaciones = $propiedad['habitaciones'];
    $wc = $propiedad['wc'];
    $parqueo = $propiedad['parqueo'];
    $vendedorId = $propiedad['vendedores_id'];
    $imagenPropiedad = $propiedad['imagen'];

//Ejecuta el query despues de el envio del form
if($_SERVER['REQUEST_METHOD'] === 'POST') {


    $nombre_propiedad = mysqli_real_escape_string($db, $_POST['nombre_propiedad']);
    $precio = mysqli_real_escape_string($db, $_POST['precio']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
    $habitaciones = mysqli_real_escape_string($db, $_POST['habitaciones']);
    $wc = mysqli_real_escape_string($db, $_POST['wc']);
    $parqueo = mysqli_real_escape_string($db, $_POST['parqueo']);
    $vendedorId = mysqli_real_escape_string($db, $_POST['vendedor']);
    $agregado = date('y/m/d');

    //Procesamiento de imagenes
    $imagen = $_FILES['imagen'];


    if(!$nombre_propiedad) {
        $errores[] = "Debes agregar un nombre de propiedad";
    }

    if(!$precio) {
        $errores[] = "Debes agregar el precio";
    }

    if(strlen($descripcion) < 50) {
        $errores[] = "Debes agregar una descripcion y debe tener almenos 40 caracteres";
    }

    if(!$habitaciones) {
        $errores[] = "Debes seleccionar el numero de habitaciones";
    }

    if(!$wc) {
        $errores[] = "Debes seleccionar el numero de wc";
    }

    if(!$parqueo) {
        $errores[] = "Debes seleccionar el numero de parqueos";
    }

    if(!$vendedorId) {
        $errores[] = "Debes seleccionar un vendedor";
    }

    //Validacion por size image - 100kb maximo
    $medida = 1000 * 1000;

    if($imagen['size'] > $medida ){
        $errores[] = "La imagen es muy pesada";
    }

    //Verificar que el arreglo de errores este vacio

    
    if(empty($errores)){

        //Crear carpeta de imagenes
        $carpetaImagenes = '../../imagenes/';

        if(!is_dir($carpetaImagenes)){
            mkdir($carpetaImagenes);
        }

        $nombreImagen = '';

        /** Upload pictures */

        //Validando si se esta cambiando la imagen o no, en caso de que si exista cambio se borrara la anterior y se agregara la nueva, de lo contrario no hara ningun cambio
        if($imagen['name']){
            //Se eliminara la imagen anterior
            unlink($carpetaImagenes . $propiedad['imagen']);

            //Generar nombre de imagen
            $nombreImagen = md5( uniqid( rand(), true ) ) . ".jpg";

            //subir imagen
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen );
        }else {
            $nombreImagen = $propiedad['imagen'];
        }

            //Guardardo de informacion en la base de datos
            $query = "UPDATE propiedades SET nombre_propiedad = '{$nombre_propiedad}', precio = '{$precio}', imagen = '{$nombreImagen}', descripcion = '{$descripcion}'
            , habitaciones = {$habitaciones}, wc = {$wc}, parqueo = {$parqueo}, vendedores_id = {$vendedorId} WHERE id = {$id}";

            $resultado = mysqli_query($db, $query);

            if($resultado) {
                //Redireccionar despues de mandar la informacion actualizada
                header("Location: /admin");
            }
    }

}


incluirTemplate('header');
?>


    <main class="contenedor seccion">
        <h1>Actualizar informacion de propiedad</h1>

        <a href="/admin" class="btn btn-success rounded">Regresar a incio</a>

        <div class="card mt-4">

            <div class="card-header">
                <h2>Datos de propiedad: <?php echo $nombre_propiedad; ?></h2>
            </div>
            <div class="card-body">
                <form class="formulario" method="POST" enctype="multipart/form-data">

                    <fieldset>

                        <legend>Informacion general</legend>

                        <label for="nombre_propiedad">Nombre propiedad:</label>
                        <input type="text" id="nombre_propiedad" name="nombre_propiedad" placeholder="Nombre de la propiedad" value="<?php echo $nombre_propiedad; ?>">

                        <label for="precio">Precio:</label>
                        <input type="number" id="precio" name="precio" placeholder="Precio propiedad" value="<?php echo $precio; ?>">

                        <label for="imagen">Imagen:</label>
                        <input class="form-control-file" type="file" id="imagen" name="imagen" accept="image/jpeg, image/png">

                        <img style="width:20rem;" src="/imagenes/<?php echo $imagenPropiedad; ?>">

                        <label for="descripcion" class="mt-2">Descripcion:</label>
                        <textarea id="descripcion" name="descripcion"><?php echo $descripcion; ?></textarea>

                    </fieldset>

                    <fieldset>

                        <legend>Informacion de la propiedad</legend>

                        <label for="habitaciones">Habitaciones:</label>
                        <input type="number" id="habitaciones" name="habitaciones" placeholder="Ej: 3" min="1" max="9" value="<?php echo $habitaciones; ?>">

                        <label for="wc">Baños:</label>
                        <input type="number" id="wc" name="wc" placeholder="Ej: 3" min="1" max="9" value="<?php echo $wc; ?>">

                        <label for="parqueo">Parqueo:</label>
                        <input type="number" id="parqueo" name="parqueo" placeholder="Ej: 3" min="1" max="9" value="<?php echo $parqueo; ?>">


                    </fieldset>

                    <fieldset>

                    <legend>Agente inmobiliario</legend>

                    <select name="vendedor">
                        <option value="">--Seleccione--</option>
                        <?php while($vendedor = mysqli_fetch_assoc($resultado)): ?>

                            <option <?php echo $vendedorId === $vendedor['id'] ? 'selected' : ''; ?> value="<?php echo $vendedor['id'] ?>"> <?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?> </option>

                        <?php endwhile; ?>
                    </select>

                    </fieldset>

                    <input type="submit" value="Guardar cambios" class="btn btn-success rounded">

            </form>

            </div>

        </div>

    </main>

<?php 
   
incluirTemplate('footer');
   
?>