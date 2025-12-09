<?php

namespace Controllers;
use MVC\Router;
use Model\Propiedad;
use Model\Vendedor;
use Intervention\Image\ImageManagerStatic as Image;

class PropiedadController {
  public static function index(Router $router) {

    $propiedades = Propiedad::all();

    $vendedores = Vendedor::all();
    $resultado = $_GET["resultado"] ?? null;

    $router->render("/propiedades/admin", [
      "propiedades" => $propiedades,
      "vendedores" => $vendedores,
      "resultado" => $resultado
    ]);
  }

  public static function crear(Router $router) {

    $propiedad = new Propiedad;
    $vendedores = Vendedor::all();
    
    //arreglo con mensaje de errores llamando el getter de errores
    $errores = Propiedad::getErrores();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {


      //Se crea una nueva instancia
      $propiedad = new Propiedad($_POST["propiedad"]);
  
  
      /* Subida de archivos a la DB */
  
  
      //Generar nombre único
      $nombreImagen = md5( uniqid(rand(), true)) . ".jpg";
  
  
      //Realiza un Resizing a la imagen con Intervention
      if($_FILES["propiedad"]["tmp_name"]["imagen"]) {
  
        //Setear la imagen
        $image = Image::make($_FILES["propiedad"]["tmp_name"]["imagen"])->fit(800,600);
        $propiedad->setImagen($nombreImagen);
  
      }
      
  
      //Validar los datos del formulario, antes de subirlo a la base de datos
      $errores = $propiedad->validar();
  
          
      //revisar que el arreglo de errores esté vacio
      if(empty($errores)){
        
  
        //Crear carpeta
        if (!is_dir(CARPETA_IMAGENES)) { //Si una carpeta de imagenes no existe, se ejecutará la sentencia se creará la carpeta imagenes
          mkdir(CARPETA_IMAGENES);
        }
  
        //Guarda la imagen en el servidor
        $image->save(CARPETA_IMAGENES . $nombreImagen);
  
        //Guarda todos los datos a la Base de Datos
        $propiedad -> guardar();
  
   
      }
  
    }
    
    $router->render("propiedades/crear", [
      "propiedad" => $propiedad,
      "vendedores" => $vendedores,
      "errores" => $errores
    ]);
  }

  public static function actualizar(Router $router) {

    $id = validar_o_redireccionar("/admin");
    $propiedad = Propiedad::find($id);
    $vendedores = Vendedor::all();
    $errores = Propiedad::getErrores();

    //Método post para actualizar
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
      
      //Asignar los datos
      $args = $_POST["propiedad"];
      
      $propiedad->sincronizar($args);

      //Metodo para validacion de datos
      $errores = $propiedad->validar();

      //Generar nombre único
      $nombreImagen = md5( uniqid(rand(), true)) . ".jpg";

      if($_FILES["propiedad"]["tmp_name"]["imagen"]) {

        //Setear la imagen
        $image = Image::make($_FILES["propiedad"]["tmp_name"]["imagen"])->fit(800,600);
        $propiedad->setImagen($nombreImagen);

      }
  
      //revisar que el arreglo de errores esté vacio
      if(empty($errores)){
      
        if($_FILES["propiedad"]["tmp_name"]["imagen"]) {
          //Almacenar la imagen
          $image->save(CARPETA_IMAGENES . $nombreImagen);
        }
        
        $propiedad->guardar();
      }

    }

    $router->render("/propiedades/actualizar", [
      "propiedad" => $propiedad,
      "vendedores" => $vendedores,
      "errores" => $errores
    ]);
  }

  public static function eliminar() {
   
    if($_SERVER["REQUEST_METHOD"] === "POST") {
    
      //Validar id
      $id = $_POST["id"];
      $id = filter_var($id, FILTER_VALIDATE_INT);
      
      if ($id) {
  
        $tipo = $_POST["tipo"];
  
        if (validarTipoContenido($tipo)) {
          $propiedad = Propiedad::find($id);
          $propiedad->eliminar();
        }  
      }
  
    }
    
  }

}