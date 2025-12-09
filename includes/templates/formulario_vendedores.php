<fieldset>

  <legend>Información general</legend>

  <label for="nombre">Nombre:</label>
  <input type="text" placeholder="Nombre de/la vendedor(a)" name="vendedor[nombre]" id="nombre" value="<?php echo s($vendedor->nombre);?>">

  <label for="apellido">Apellido:</label>
  <input type="text" placeholder="Apellido vendedor(a)" name="vendedor[apellido]" id="apellido" value="<?php echo s($vendedor->apellido);?>">


</fieldset>

<fieldset>

  <legend>Información extra</legend>

  <label for="telefono">Teléfono:</label>
  <input type="text" placeholder="Telefono vendedor(a)" name="vendedor[telefono]" id="telefono" value="<?php echo s($vendedor->telefono);?>">

</fieldset>