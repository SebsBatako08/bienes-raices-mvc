<?php

  require "funciones.php";
  require "config/databases.php";
  require __DIR__ . "/../vendor/autoload.php";

//Conectamos a la Base de datos
$db = conectarDB();


/* En este momento, usaremos ese archivo como principal que va a orquestar y llamar las funciones y clases*/

use Model\ActiveRecord;

ActiveRecord::setDB($db);
