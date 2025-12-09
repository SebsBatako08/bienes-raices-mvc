<fieldset>
        <legend>Información general</legend>

        <label for="titulo">Titulo:</label>
        <input type="text" placeholder="Titulo de la propiedad" name="propiedad[titulo]" id="titulo" value="<?php echo s($propiedad->titulo); ?>" > <!-- Agregamos el atrib. name, nos permitirá leer lo que el usuario escriba (con get) -->

        <label for="precio">Precio: ($MXN)</label>
        <input value="<?php echo s($propiedad->precio); ?>" type="number" placeholder="Precio de la propiedad" name="propiedad[precio]" id="precio">

        <label for="imagen">Imagen (máximo 1 Mb) :</label>
        <input type="file" id="imagen" accept="image/jpeg, image/png" name="propiedad[imagen]" >

        <?php if($propiedad->imagen): ?>

          <img src="/imagenes/<?php echo $propiedad->imagen ?>" alt="" class="imagen-small">
        
        <?php endif; ?>

        <label for="descripcion">Descripcion:</label>
        <textarea id="descripcion" name="propiedad[descripcion]"><?php echo s($propiedad->descripcion); ?></textarea>

      </fieldset>

      <fieldset>
        <legend>Información de la Propiedad</legend>

        <label for="habitaciones">Habitaciones:</label>
        <input value="<?php echo s($propiedad->habitaciones); ?>" type="number" name="propiedad[habitaciones]" placeholder="Ej: 3" id="habitaciones" min="1" max="15" >

        <label for="wc">Baños:</label>
        <input value="<?php echo s($propiedad->wc); ?>" type="number" name="propiedad[wc]" placeholder="Ej: 3" id="wc" min="1" max="9" >

        <label for="estacionamiento">Estacionamiento:</label>
        <input value="<?php echo ($propiedad->estacionamiento); ?>" type="number" name="propiedad[estacionamiento]" placeholder="Ej: 3" id="estacionamiento" min="1" max="9" >
      </fieldset>

      <fieldset>

          <legend>Vendedor</legend>

          <label for="vendedor">Vendedor</label>
          <select name="propiedad[vendedorId]" id="vendedor">
            <option selected value="">--Seleccionar vendedor--</option>
            <?php foreach($vendedores as $vendedor) { ?>
              <option 
                <?php echo $propiedad->vendedorId === $vendedor->id ? "selected" : ""; ?>
                value="<?php echo s($vendedor->id);?>"><?php echo s($vendedor->nombre) . " " . s($vendedor->apellido); ?></option>
            <?php } ?>
          </select>
      </fieldset>