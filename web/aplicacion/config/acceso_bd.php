<?php

mysqli_report(MYSQLI_REPORT_OFF);

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");

$bd=mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);
if($bd->connect_errno){
    paginaError("no se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("utf8");
