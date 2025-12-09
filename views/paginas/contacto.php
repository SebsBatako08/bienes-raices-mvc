<main class="contenedor seccion">
  <h1>Contacto</h1>

  <?php
    if($mensaje) { ?>
       <p class='alerta exito'><?php echo $mensaje ?></p>;
    <?php } ?>
  

  <picture>
    <source srcset="build/img/destacada3.webp" type="image/webp">
    <source srcset="build/img/destacada3.jpg" type="image/jpg">
    <img loading="lazy" src="build/img/destacada3.jpg" alt="Imagen Contacto">
  </picture>

  <h2>Llene el formulario de contacto</h2>

  <form class="formulario" action="/contacto" method="post">
    <fieldset>

      <legend>Informacion Personal</legend>

      <label for="nombre">Nombre: </label>
      <input type="text" placeholder="Tu Nombre" id="nombre"  name="contacto[nombre]" required>
      
      <label for="mensaje">Mensaje: </label>
      <textarea id="mensaje" name="contacto[mensaje]" required></textarea>

    </fieldset>
    
    <fieldset>
      
      <legend>Informacion sobre la Propiedad</legend>

      <label for="opciones">Vende o Compra: </label>
      <select id="opciones" name="contacto[tipo]" required>
        <option value="" disabled selected>-- Seleccione --</option>
        <option value="Compra">Compra</option>
        <option value="Vende">Vende</option>
      </select>

      <label for="presupuesto">Precio o Presupuesto: $MXN </label>
      <input type="number" placeholder="Tu Presupuesto" id="presupuesto" name="contacto[precio]" required>

    </fieldset>

    <fieldset>
      <legend>Contacto</legend>

      <label>¿Cómo desea ser contactado?</label>

      <div class="forma-contacto">
        <label for="contactar-telefono">Teléfono</label>
        <input type="radio" value="telefono" id="contactar-telefono" name="contacto[contacto]" required>

        <label for="contactar-email">Correo Electronico</label>
        <input type="radio" value="email" id="contactar-email" name="contacto[contacto]" required>
      </div>

      <div id="contacto"></div>


    </fieldset>

    <input type="submit" value="Enviar" class="boton-verde">

  </form>
</main>