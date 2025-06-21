<?php 

//Importando la conexion con la base de datos
require '../includes/config/database.php';
$db = conectarDB();

//query
$query = "SELECT * FROM propiedades";

//Consulta a la base de datos
$resultado = mysqli_query($db, $query);

require '../includes/funciones.php';
incluirTemplate('header');

?>

    <main class="contenedor seccion">
        <h1>Realestate admin</h1>

        
        <a href="/admin/propiedades/crear.php" class="boton boton-verde rounded">Nueva propiedad</a>

        <table class="table table-striped mt-3 text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <!--<th>Imagen</th>-->
                    <th>Precio</th>
                    <th>Baños</th>
                    <th>Parqueo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php while($propiedad = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $propiedad['id']; ?></td>
                    <td><?php echo $propiedad['nombre_propiedad']; ?></td>
                    <!--td><img src="/imagenes/3becf1463e16e7693101d45e09065d0e.jpg" class="imagen-tabla" alt=""></td>-->
                    <td><?php echo $propiedad['precio']; ?></td>
                    <td><?php echo $propiedad['wc']; ?></td>
                    <td><?php echo $propiedad['parqueo']; ?></td>
                    <td>
                        <a href="" class="btn btn-danger">Borrar</a>
                        <a href="admin/propiedades/actualizar.php?id=<?php echo $propiedad['id'] ?>" class="btn btn-warning">Actualizar</a>
                    </td>
                </tr>
                <?php endwhile ?>
            </tbody>

        </table>

    </main>

<?php 
   
incluirTemplate('footer');
   
?>