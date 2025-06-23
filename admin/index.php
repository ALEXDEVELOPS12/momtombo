<?php 
require '../includes/funciones.php';
$auth = estaAuth();

if(!$auth){
    header('Location: /');
}


//Importando la conexion con la base de datos
require '../includes/config/database.php';
$db = conectarDB();

//query
$query = "SELECT * FROM propiedades";

//Consulta a la base de datos
$resultado = mysqli_query($db, $query);

//Validando la accion de eliminar el registro de la propiedad (si se detecta que el form de borrar se activa entonces procede a validar)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Validando si se estan accionando el metodo POST
    $id = $_POST['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    //si se detecta la accion del form/boton eliminar entonces se accionara la consulta DELETE en la base de datos
    if($id){

        //Remover el archivo de la imagen tanto de la base de datos como del server
        $query = "SELECT imagen FROM propiedades WHERE id = {$id}";
        $resultado = mysqli_query($db, $query);
        $propiedad = mysqli_fetch_assoc($resultado);

        //Al cumplirse la consulta anterir entonces se manda a remover la imagen de la carpeta de imagenes en el server
        unlink('../imagenes/' . $propiedad['imagen']);

        //Se cumple el borrado de la propiedad despues de haber validado la accion del metodo POST y que dicho metodo traia un ID que existe en base de datos
        $query = "DELETE FROM propiedades WHERE id = {$id}";
        $resultado = mysqli_query($db, $query);

        //Si se cumple la condicion anterior entonces se redireccionara a indice de nuevo
        if($resultado){
            header('location: /admin');
        }
    }

}

incluirTemplate('header');

?>

    <main class="contenedor seccion">
        <h1>Realestate admin</h1>

        
        <a href="/admin/propiedades/crear.php" class="btn btn-success rounded">Nueva propiedad</a>

        <div class="card mt-4">

        <div class="card-header">
            <h2>Informacion de propiedades disponibles</h2>
        </div>
        <div class="card-body">

        </div>
            <table class="table table-striped mt-3 text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Baños</th>
                        <th>Parqueo</th>
                        <th>Habitaciones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($propiedad = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo $propiedad['id']; ?></td>
                        <td><?php echo $propiedad['nombre_propiedad']; ?></td>
                        <td><?php echo $propiedad['precio']; ?></td>
                        <td><img style="width: 15rem;" src="/imagenes/<?php echo $propiedad['imagen'] ?>" class="imagen-tabla" alt=""></td>
                        <td><?php echo $propiedad['wc']; ?></td>
                        <td><?php echo $propiedad['parqueo']; ?></td>
                        <td><?php echo $propiedad['habitaciones']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $propiedad['id']; ?>">
                                <input type="submit" class="btn btn-danger" value="Remover">
                            </form>
                            <a href="admin/propiedades/actualizar.php?id=<?php echo $propiedad['id']; ?>" class="btn btn-warning">Actualizar</a>
                        </td>
                    </tr>
                    <?php endwhile ?>
                </tbody>

            </table>
        </div>

    </main>

<?php 
   
incluirTemplate('footer');
   
?>