<?php
  
function conectarDB() : mysqli {
  $db = new mysqli("localhost", "root", "admin", "bienesraices_crud");

  if (!$db) {
    echo "Ooops, hay un error en la conexión en la base de datos";
    exit;
  }

  return $db;

}