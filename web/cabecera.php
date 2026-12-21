<?php

include_once(dirname(__FILE__) . "/aplicacion/config/acceso_bd.php");

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);

spl_autoload_register(function ($clase) {
    $ruta = RUTABASE . "/aplicacion/clases/";
    $fichero = $ruta . "$clase.php";

    if (file_exists($fichero)) {
        require_once($fichero);
    } else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});

include(RUTABASE . "/aplicacion/plantilla/plantilla.php");

//creo todos los objetos que necesita mi aplicación
//-------------para la relación 8
const COLORESTEXTO = [
    "negro"=>"black", 
    "blanco"=>"white", 
    "azul"=>"blue", 
    "marron"=>"brown"
];
const COLORESFONDO = [
    "blanco"=>"white",
    "rojo"=>"red", 
    "verde"=>"green", 
    "azul"=>"blue",
    "morado"=>"purple"
];

session_start();//inicia la sesion

$acl = new ACLBD($servidor, $usuario, $contrasenia, $basedatos);
$acceso = new Acceso();