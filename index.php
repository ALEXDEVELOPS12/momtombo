<?php 

require 'includes/funciones.php';
incluirTemplate('header', $inicio = true);

?>

    <main class="contenedor seccion">
        <h1>Momotombo realstate te ofrece comodidad y calidad</h1>

        <div class="iconos-nosotros">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="Icono seguridad" loading="lazy">
                <h3>Seguridad</h3>
                <p>Te ofrecemos propiedades en zonas seguras, recidenciales con seguridad 24/7 asi como apartamentos en las mejores zonas del pais, siempre buscamos tu comodidad y seguridad</p>
            </div>
            <div class="icono">
                <img src="build/img/icono2.svg" alt="Icono Precio" loading="lazy">
                <h3>Precio</h3>
                <p>Te ofrecemos los mejores precios en el mercado de renta de viviendas, tenemos muchas opciones para ti dependiendo de tu presupuesto</p>
            </div>
            <div class="icono">
                <img src="build/img/icono3.svg" alt="Icono Tiempo" loading="lazy">
                <h3>Agenda tu cita</h3>
                <p>Si estas interezado en una de nuestras porpiedades puedes agendar tu cita y con gusto te atenderemos en la fecha y hora que lo necesites</p>
            </div>
        </div>
    </main>

    <section class="seccion contenedor">
        <h2>Casas y apartamentos en renta</h2>

        <?php 
        $limite = 3;
            include 'includes/templates/anuncios.php'; 
        ?>

        <div class="alinear-derecha">
            <a href="anuncios.php" class="btn btn-success rounded">Ver mas propiedades</a>
        </div>
    </section>

    <section class="imagen-contacto">
        <h2>Encuentra el lugar ideal para rentar</h2>
        <p>Llena el formulario de contacto y nos comunicaremos contigo</p>
        <a href="contacto.php" class="btn btn-warning rounded"> <i class="fa fa-comment"></i>Contactános</a>
    </section>

    <div class="contenedor seccion seccion-inferior">
        <section class="blog">
            <h3>Para mas informacion visita nuestro blog</h3>

            <article class="entrada-blog">
                <div class="imagen">
                    <picture>
                        <source srcset="build/img/blog1.webp" type="image/webp">
                        <source srcset="build/img/blog1.jpg" type="image/jpeg">
                        <img loading="lazy" src="build/img/blog1.jpg" alt="Texto Entrada Blog">
                    </picture>
                </div>

                <div class="texto-entrada">
                    <a href="#">
                        <h4>Comodidad al mejor precio</h4>
                        <p>
                            Comodidad al mejor precio en el mercado de bienes raices a nivel nacional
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
                    <a href="#">
                        <h4>Zonas recidenciales</h4>
                        <p>
                            Casas y departamentos en zonas recidenciales con seguridad 24-7
                        </p>
                    </a>
                </div>
            </article>
        </section>

        <section class="testimoniales">
            <h3>Comentarios recientes</h3>

            <div class="testimonial bg-success">
                <blockquote>
                    El personal se comportó de una excelente forma, muy buena atención y la casa que me ofrecieron cumple con todas mis expectativas.
                </blockquote>
                <p> Mauricio Hernandez </p>
            </div>
        </section>
    </div>

<?php 
   
    incluirTemplate('footer');
   
?>