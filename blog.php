<?php 

require 'includes/funciones.php';
incluirTemplate('header', $inicio = true);

?>

    <main class="contenedor seccion contenido-centrado">
        <h1>Momotombo realstate te ofrece: </h1>

        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/blog1.webp" type="image/webp">
                    <source srcset="build/img/blog1.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/blog1.jpg" alt="Texto Entrada Blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="entrada.php">
                    <h4>Lujo y comodidad</h4>

                    <p>
                        Tenemos las mejores opciones del mercado para renta de casas o departamentos de lujo en Managua y las afueras de la ciudad
                    </p>
                </a>
            </div>
        </article>

        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/blog2.webp" type="image/webp">
                    <source srcset="build/img/blog2.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/blog2.jpg" alt="Texto Entrada Blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="entrada.php">
                    <h4>Las mejores zonas</h4>

                    <p>
                        Casas y departamentos en zonas recidenciales con seguridad 24-7
                    </p>
                </a>
            </div>
        </article>

        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/blog3.webp" type="image/webp">
                    <source srcset="build/img/blog3.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/blog3.jpg" alt="Texto Entrada Blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="entrada.php">
                    <h4>Interiores de lujo</h4>

                    <p>
                        Te ofrecemos lo mejor de lo mejor en interiores para que tu estadia sea de lo mejor y te sientas como en casa
                    </p>
                </a>
            </div>
        </article>

        <article class="entrada-blog">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/blog4.webp" type="image/webp">
                    <source srcset="build/img/blog4.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/blog4.jpg" alt="Texto Entrada Blog">
                </picture>
            </div>

            <div class="texto-entrada">
                <a href="entrada.php">
                    <h4>Amueblado de lujo</h4>

                    <p>
                        Contamos con opciones amuebladas para que no te preocupes por nada mas que confirmarnos que propiedad deseas y como lo deseas
                    </p>
                </a>
            </div>
        </article>
    </main>

   <?php 
   
    incluirTemplate('footer');
   
   ?>