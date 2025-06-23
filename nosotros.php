<?php 

require 'includes/funciones.php';
incluirTemplate('header');

?>

    <main class="contenedor seccion">
        <h1>¿Quieres saber mas sobre nosotros?</h1>

        <div class="contenido-nosotros">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/nosotros.webp" type="image/webp">
                    <source srcset="build/img/nosotros.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/nosotros.jpg" alt="Sobre Nosotros">
                </picture>
            </div>

            <div class="texto-nosotros">
                <blockquote>
                    Pioneros en la renta de propiedades de lujo y adaptables a todo tipo de presupuesto
                </blockquote>

                <p>Momotombo Real Estate inició en Nicaragua en el año 2005 con el compromiso de contribuir al desarrollo de nuestro país ofreciendo al mercado de bienes raíces una forma diferente de ofertar y adquirir propiedades.

Desde nuestros inicios, nos hemos enfocado siempre en brindar la mejor atención a todos y cada uno de nuestros clientes poniendo la honestidad como principio básico de nuestro desempeño.

Hemos laborado en instituciones nacionales e internacionales en donde la confiabilidad y el servicio al cliente son la norma, y en donde la ética profesional se vuelve un elemento crucial.

Momotombo Real Estate es una empresa dinámica y ansiosa de retos que ofrece a nuestros clientes la mejor opción en el mercado de bienes inmuebles, ganándose así su confianza.</p>

            </div>
        </div>
    </main>

    <section class="contenedor seccion">
        <h1>Más Sobre Nosotros</h1>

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
    </section>

   <?php 
   
    incluirTemplate('footer');
   
   ?>