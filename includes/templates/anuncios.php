 <?php 
 //Importa la conexion a la base de datos
    require 'includes/config/database.php';
    $db = conectarDB();

 //Crear la consulta de la informacion
    $query = "SELECT * FROM propiedades LIMIT {$limite}";

 //Obtener la informacion
    $resultado = mysqli_query($db, $query);
 
 
 ?>
 
 <div class="contenedor-anuncios">

        <?php while($propiedad = mysqli_fetch_assoc($resultado)): ?>

            <div class="anuncio">
               

                <img loading="lazy" src="/imagenes/<?php echo $propiedad['imagen']; ?>" alt="anuncio">

                <div class="contenido-anuncio">
                    <h3><?php echo $propiedad['nombre_propiedad'] ?></h3>
                    <p><?php echo $propiedad['descripcion'] ?></p>
                    <p class="precio">$ <?php echo $propiedad['precio'] ?></p>

                    <ul class="iconos-caracteristicas">
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
                            <p><?php echo $propiedad['wc'] ?></p>
                        </li>
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
                            <p><?php echo $propiedad['parqueo'] ?></p>
                        </li>
                        <li>
                            <img class="icono" loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono habitaciones">
                            <p><?php echo $propiedad['habitaciones'] ?></p>
                        </li>
                    </ul>

                    <a href="anuncio.php?id=<?php echo $propiedad['id']; ?>" class="btn btn-warning">
                        Ver Propiedad
                    </a>
                </div><!--.contenido-anuncio-->
            </div><!--anuncio-->
            <?php endwhile; ?>

        </div> <!--.contenedor-anuncios-->

<?php 

//Cerrar conexion a base de datos
mysqli_close($db);

?>