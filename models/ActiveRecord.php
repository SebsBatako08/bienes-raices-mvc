<?php

namespace Model;

class ActiveRecord {
  
  // Base de datos
  /* A la variable db está protected porque la conexion a la base de datos se requiere en la clase y static, porque la conexion a la base de datos aunque hagamos mil conexiones, será la misma */
  protected static $db;
  protected static $columnasDB = [];
  protected static $tabla = "";

  //Errores
  protected static $errores = [];



  //Definir conexión a la BD
  public static function setDB($database) {
    self::$db = $database;
  }



  public function guardar() {
    if(!is_null($this->id)) {
      //Actualizar
      $this->actualizar();
    } else {
      //Crear
      $this->crear();
    }
  }

  public function crear() {

    //Sanitizar los datos
    $datos = $this->sanitizarDatos();
        
    //Insertar en la base de datos (Cambia la sintaxis para la forma orientado a objetos)
    $query = " INSERT INTO " . static::$tabla . " (";
    $query .= join(', ', array_keys($datos)); //array keys accede las llaves del arreglo, o atributos
    $query .= ") VALUES ('";
    $query .= join("', '", array_values($datos)); //array values accede los valores contenidos del arreglo
    $query .= "')";

    $resultado = self::$db->query($query);

    //Mensaje de exito o de error
    if ($resultado) {
      //Redireccionando al usuario
      header("Location: /admin?resultado=1");
    }

  }

  public function actualizar() {

    //Sanitizar los datos
    $datos = $this->sanitizarDatos();
    
    $valores = [];
    foreach($datos as $key => $value) {
      $valores[] = "{$key}='{$value}'";
    }
    $query = "UPDATE " . static::$tabla . " SET ";
    $query .= join(", ", $valores);
    $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
    $query .= "LIMIT 1 ";

    $resultado = self::$db->query($query);

    if ($resultado) {
      //Redireccionando al usuario
      header("Location: /admin?resultado=2");
    }
  }

  //Eliminar un registro
  public function eliminar() {
    $query = "DELETE FROM " . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1 ";
    $resultado = self::$db->query($query);

    if ($resultado) {
      $this->borrarImagen();
      //Redireccionando al usuario
      header("Location: /admin?resultado=3");
    }
  }

  //Identificar y unir los atributos de la BD
  public function datos() {
    $datos = [];
    foreach(static::$columnasDB as $columna) {
      if($columna === "id")
        continue;
      $datos[$columna] = $this->$columna;
    }
    return $datos;
  }

  //Sanitizar los atributos como protección de Inyeccion SQL
  public function sanitizarDatos() {
    $datos = $this->datos();
    $sanitizado = [];
    foreach($datos as $key => $value) {
      $sanitizado[$key] = self::$db->escape_string($value); 
    }

    return $sanitizado;

  }

  //Subida de archivos 
  public function setImagen($imagen) {
    //Elimina la imagen previa
    if(!is_null($this->id)) {
      $this->borrarImagen();
    }
    //Asignar al atributo imagen el nombre de la imagen
    if ($imagen) {
      $this->imagen = $imagen;
    }

  }

  //Eliminacion de archivos
  public function borrarImagen() {
    //Comprobar si existe el archivo
    $existeArchivo = file_exists(CARPETA_IMAGENES . $this->imagen);
    if($existeArchivo) {
      unlink(CARPETA_IMAGENES . $this->imagen);
    }
  }

  //Validacion
  public static function getErrores() {
    return static::$errores;
  }

  public function validar() {

    static::$errores = [];
    return self::$errores;
  }

  //Lista todas los registros
  public static function all() {
    $query = "SELECT * FROM " . static::$tabla;
    $resultado = self::consultarSQL($query);

    return $resultado;
  }

  //Obtiene determinado numero de registros
  public static function get($cantidad) {
    $query = "SELECT * FROM " . static::$tabla . " LIMIT " . $cantidad;
    $resultado = self::consultarSQL($query);

    return $resultado;
  }

  //Busca un registro por su ID
  public static function find($id) {
    $query = "SELECT * FROM " . static::$tabla . " WHERE id = {$id}";
    $resultado = self::consultarSQL($query);
    return array_shift($resultado);
  }

  //Convierte los resultados que son array a object
  public static function consultarSQL($query) {
    //Consultar la Base de Datos
    $resultado = self::$db->query($query);

    //Iterar los resultados
    $array = [];
    while($registro = $resultado->fetch_assoc()) {
      $array[] = static::crearObjeto($registro);
    }

    //Liberar la memoria
    $resultado->free();

    //Retornar los resultados
    return $array;
  }

  protected static function crearObjeto($registro) {
    $objeto = new static;

    foreach($registro as $key => $value) {
      if (property_exists($objeto, $key)) {
        $objeto -> $key = $value;
      }
    }
    return $objeto;
  }

  //Sincronizar el objeto en memoria con los cambios realizados por el usuario
  public function sincronizar($args = []) {
    foreach($args as $key => $value ) {
      if(property_exists($this, $key) && !is_null($value)) {
        $this->$key = $value;
      }
    }
  } 

}