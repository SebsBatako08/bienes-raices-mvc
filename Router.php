<?php

namespace MVC;

class Router {

  public $rutasGET = [];
  public $rutasPOST = [];

  public function get($url, $fun) {
    $this->rutasGET[$url] = $fun;
  }
  public function post($url, $fun) {
    $this->rutasPOST[$url] = $fun;
  }

  public function comprobarRutas() {

    session_start();

    $auth = $_SESSION["login"] ?? null;

    //Arreglo de rutas protegidas
    $rutas_protegidas = ["/admin", "/propiedades/crear", "/propiedades/actualizar", "/propiedades/eliminar", "/vendedores/crear", "/vendedores/actualizar", "/vendedores/eliminar"];

    $urlActual = $_SERVER["PATH_INFO"] ?? "/";
    $metodo = $_SERVER["REQUEST_METHOD"];

    if($metodo === "GET") {
      $fun = $this->rutasGET[$urlActual] ?? null; 
    } else {
      $fun = $this->rutasPOST[$urlActual] ?? null; 
    }

    //Proteger las rutas
    if(in_array($urlActual, $rutas_protegidas) && !$auth) {
      header("Location: /");
    }
    
    if($fun) {
      //La URL existe y hay una funcion asociada
       call_user_func($fun, $this);
    } else {
      echo "<h2>404 Page Not Found</h2>";
    }
  }

  //Muestra una vista, tambien llamado view en algunos frameworks
  public function render($view, $datos = []) {

    foreach($datos as $key => $value) {
      $$key = $value;
    }

    //comienza a almacenar en memoria, esta vista
    ob_start();
    include_once __DIR__ . "/views/$view.php"; //vista dinamica

    //Almacenado a la variable contenido
    $contenido = ob_get_clean();

    include_once __DIR__ . "/views/layout.php";
  }
}