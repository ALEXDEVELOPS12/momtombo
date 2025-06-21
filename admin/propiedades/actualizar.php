<?php 

$id = $_GET['id'];
$id =filter_var($id, FILTER_VALIDATE_INT);

if(!$id) {
    header('Location: /admin');
}

require '../../includes/config/database.php';

$db = conectarDB();

//obtener datos de la propiedad
$consulta = "SELECT * FROM propiedades WHERE id = {$id}";
$resultado = mysqli_query($db, $consulta);
$propiedad = mysqli_fetch_assoc($resultado);


//Consulta para traer los vendedores desde la db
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

    //echo "<pre>";
    //var_dump($errores);
    //echo "</pre>";

    //Verificar que el arreglo de errores este vacio
    if(empty($errores)){
        /** Upload pictures */

        //Crear carpeta de imagenes
        //$carpetaImagenes = '../../imagenes/';

        //if(!is_dir($carpetaImagenes)){
           // mkdir($carpetaImagenes);
        //}

        //Generar nombre de imagen
        //$nombreImagen = md5( uniqid( rand(), true ) ) . ".jpg";

        //subir imagen
        //move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen );

            //Guardardo de informacion en la base de datos
            $query = "UPDATE propiedades SET nombre_propiedad = '{$nombre_propiedad}', precio = '{$precio}', descripcion = '{$descripcion}'
            , habitaciones = {$habitaciones}, wc = {$wc}, parqueo = {$parqueo}, vendedores_id = {$vendedorId} WHERE id = {$id}";

            echo $query;

            exit;

            $resultado = mysqli_query($db, $query);

            if($resultado) {
                //Redireccionar despues de mandar la informacion

                header("Location: /admin");
            }
    }

}

require '../../includes/funciones.php';
incluirTemplate('header');
?>


    <main class="contenedor seccion">
        <h1>Actualizar informacion de propiedad</h1>

        <a href="/admin" class="boton boton-verde rounded">Regresar a incio</a>

        <form class="formulario" method="POST" enctype="multipart/form-data">

            <fieldset>

                <legend>Informacion general</legend>

                <label for="nombre_propiedad">Nombre propiedad:</label>
                <input type="text" id="nombre_propiedad" name="nombre_propiedad" placeholder="Nombre de la propiedad" value="<?php echo $nombre_propiedad; ?>">

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" placeholder="Precio propiedad" value="<?php echo $precio; ?>">

                <label for="precio">Imagen:</label>
                <input class="form-control-file" type="file" id="imagen" name="imagen" accept="image/jpeg, image/png">

                <img src="/imagenes/<?php echo $imagenPropiedad; ?>" alt="">

                <label for="descripcion">Descripcion:</label>
                <textarea id="descripcion" name="descripcion"><?php $descripcion; ?></textarea>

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

            <input type="submit" value="Actualizar" class="boton boton-verde rounded">

        </form>

    </main>

<?php 
   
incluirTemplate('footer');
   
?>