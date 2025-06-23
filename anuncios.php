<?php 

require 'includes/funciones.php';
incluirTemplate('header');

?>

    <main class="mt-5 seccion contenedor">
        <h1>Casas y apartamentos en renta</h1>

            <?php 
                $limite = 10;
                include 'includes/templates/anuncios.php'; 
            ?>

    </main>

<?php 

    incluirTemplate('footer');
   
?>