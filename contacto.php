
<?php 

require 'includes/funciones.php';
incluirTemplate('header', $inicio = true);

?>

    <main class="contenedor seccion">
        <h1>Contactanos para mayor informacion de las propiedades</h1>

        <picture>
            <source srcset="build/img/destacada3.webp" type="image/webp">
            <source srcset="build/img/destacada3.jpg" type="image/jpeg">
            <img loading="lazy" src="build/img/destacada3.jpg" alt="Imagen Contacto">
        </picture>

        <h2>Por favor llene el formulario para ponernos en contacto</h2>

        <form class="formulario">
            <fieldset>
                <legend>Información Personal de inquilino</legend>

                <label for="nombre">Nombre</label>
                <input type="text" placeholder="Tu Nombre" id="nombre">

                <label for="nombre">Cedula</label>
                <input type="text" placeholder="Tu Cedula" id="cedula">

                <label for="email">E-mail</label>
                <input type="email" placeholder="Tu Email" id="email">

                <label for="telefono">Teléfono</label>
                <input type="tel" placeholder="Tu Teléfono" id="telefono">

                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje"></textarea>
            </fieldset>

            <fieldset>
                <legend>Información sobre la propiedad de interes</legend>

                <label for="opciones">Casa o apartamento:</label>
                <select id="opciones">
                    <option value="" disabled selected>-- Seleccione --</option>
                    <option value="Compra">Casa</option>
                    <option value="Vende">Apartamento</option>
                </select>

                <label for="presupuesto">Presupuesto disponible</label>
                <input type="number" placeholder="Tu Precio o Presupuesto" id="presupuesto">

                <label for="presupuesto">Ubicación deseada</label>
                <input type="text" placeholder="Ubicación deseada" id="ubicacion">

                <label for="presupuesto">Numero de habitaciones</label>
                <input type="text" placeholder="Numero de habitaciones" id="habitaciones">

                <label for="presupuesto">Numero de baños</label>
                <input type="text" placeholder="Numero de baños" id="baños">

            </fieldset>

            <fieldset>
                <legend>Modo de contacto</legend>

                <p>¿Como desea ser contactado?</p>

                <div class="forma-contacto">
                    <label for="contactar-telefono">Teléfono</label>
                    <input name="contacto" type="radio" value="telefono" id="contactar-telefono">

                    <label for="contactar-email">E-mail</label>
                    <input name="contacto" type="radio" value="email" id="contactar-email">
                </div>

                <p>Si eligió teléfono, por favor confirme fecha y hora para llamarle</p>

                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha">

                <label for="hora">Hora:</label>
                <input type="time" id="hora" min="09:00" max="18:00">

            </fieldset>

            <input type="submit" value="Enviar" class="boton-verde">
        </form>
    </main>

   <?php 
   
    incluirTemplate('footer');
   
   ?>