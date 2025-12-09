<?php 

namespace Model;

class Vendedor extends ActiveRecord {

  protected static $tabla = "vendedores";
  protected static $columnasDB = ["id", "nombre", "apellido", "telefono"];

  public $id;
  public $nombre;
  public $apellido;
  public $telefono;
  
  //definimios el constructor
  public function __construct($args = []) {
    $this->id = $args["id"] ?? null ;
    $this->nombre = $args["nombre"] ?? "" ;
    $this->apellido = $args["apellido"] ?? "" ;
    $this->telefono = $args["telefono"] ?? "" ;
  }

  public function validar() {
    if(!$this->nombre) {
      self::$errores[] = "Debes añadir un nombre";
    }

    if(!$this->apellido) {
      self::$errores[] = "Debes añadir un apellido";
    }

    if(!$this->telefono) {
      self::$errores[] = "Debes añadir un numero de telefono";
    }

    //Expresion regular, que valide que el numero de telefono sea de formato adecuado
    if(!preg_match("/[0-9]{10}/", $this->telefono)) {
      self::$errores[] = "El formato es invalido";
    }

    return self::$errores;
  }
}