<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

//quita el registro del usuario (pasa a estar no validado)
$acceso->quitarRegistroUsuario();
header("location: ../principal/index.php");//vuelve a la página de inicio