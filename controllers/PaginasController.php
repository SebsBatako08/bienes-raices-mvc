<?php
  	
namespace Controllers;

use MVC\Router;
use Model\Propiedad;
use PHPMailer\PHPMailer\PHPMailer;

class PaginasController {
  public static function index(Router $router) {
    $propiedades = Propiedad::get(3);
    $inicio = true;

    $router->render("paginas/index", [
      "propiedades" => $propiedades,
      "inicio" => $inicio
    ]);
  }

  public static function nosotros(Router $router) {
    $router->render("paginas/nosotros");
  }

  public static function propiedades(Router $router) {
    $propiedades = Propiedad::all();

    $router->render("paginas/propiedades", [
      "propiedades" => $propiedades
    ]);
  }

  public static function propiedad(Router $router) {
    $id = validar_o_redireccionar("/propiedades");

    //Buscar la propiedad por su id
    $propiedad = Propiedad::find($id);

    $router->render("/paginas/propiedad", [
      "propiedad" => $propiedad
    ]);
  }

  public static function blog(Router $router) {
    $router->render("/paginas/blog");
  }

  public static function entrada(Router $router) {
    $router->render("/paginas/entrada");
  }

  public static function contacto(Router $router) {

    $mensaje = null;

    if($_SERVER["REQUEST_METHOD"] === "POST") {

      $respuestas = $_POST["contacto"];


      //Crear una instancia de PHPMailer
      $mail = new PHPMailer();

      //Configurar SMTP
      $mail->isSMTP();
      $mail->Host = "sandbox.smtp.mailtrap.io";
      $mail->SMTPAuth = true;
      $mail->Username = "816bfa095aa005";
      $mail->Password = "7b6debc3fd21a6";
      $mail->SMTPSecure = "tls";
      $mail->Port = 2525;

      //Configurar el contenido del mail
      $mail->setFrom("admin@bienesraices.com");
      $mail->addAddress("admin@bienesraices.com", "BienesRaices.com");
      $mail->Subject = "Has recibido un nuevo mensaje";

      //Habilitar HTML
      $mail->isHTML();
      $mail->CharSet = "UTF-8";

      //Definir el contenido
      $contenido = "<html>";
      $contenido .= "<p>Has recibido un nuevo mensaje</p>";
      $contenido .= "<p>Nombre: " . $respuestas["nombre"]  .  " </p>";

      //Enviar de forma condicional algunos campos de email o telefono
      if($respuestas["contacto"] === "telefono") {
        //Es telefono, entonces agregamos el campo de telefono
        $contenido .= "<p>Eligió ser contactado por teléfono</p>";
        $contenido .= "<p>Teléfono: " . $respuestas["telefono"]  .  " </p>";
        $contenido .= "<p>Fecha Contacto: " . $respuestas["fecha"]  .  " </p>";
        $contenido .= "<p>Hora: " . $respuestas["hora"]  .  " </p>";
      } else {
        //Es email, entonces agregamos el campo de email
        $contenido .= "<p>Eligió ser contactado por correo</p>";
        $contenido .= "<p>Email: " . $respuestas["email"]  .  " </p>";
      }

      $contenido .= "<p>Mensaje: " . $respuestas["mensaje"]  .  " </p>";
      $contenido .= "<p>Vende o compra: " . $respuestas["tipo"]  .  " </p>";
      $contenido .= "<p>Precio o presupuesto:  $" . $respuestas["precio"]  .  " </p>";
      $contenido .= "</html>";

      $mail->Body = $contenido;
      $mail->AltBody = "Texto alternativo sin HTML";

      //Enviar el email
      if($mail->send()) {
        $mensaje = "Mensaje enviado correctamente :)";
      } else {
        $mensaje = "El mensaje no se pudo enviar :(";
      }
     
    }

    $router->render("/paginas/contacto", [
      "mensaje" => $mensaje
    ]);
  }
}