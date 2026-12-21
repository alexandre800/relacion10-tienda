<?php
include_once(dirname(__FILE__) . "/cabecera.php");

$barra = [
    ["TEXTO" => "Tienda", "ENLACE" => "index.php"]
];

//si se pulsa el botón de iniciar sesión, redirige a login.php 
if (isset($_POST["login"])) {
    header("location: /aplicacion/acceso/login.php");
}
//si se pulsa el botón de cerrar sesión, redirige a logout.php 
if (isset($_POST["logout"])) {
    header("location: /aplicacion/acceso/logout.php");
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relación 10", $barra);
cuerpo($acceso); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera()
{
}

//vista
function cuerpo(Acceso $acceso)
{

?>

    <!--solo en index.php, se puede iniciar o cerrar sesión-->
    <form action="" method="post">
        <input type="submit" name="login" value="Iniciar sesión">
        <input type="submit" name="logout" value="Cerrar sesión">
    </form>

    <h1>Tienda</h1>

<?php

if(!$acceso->puedePermiso(1)){
    ?>
    <h2>No tiene permisos necesarios para acceder a la tienda, inicie sesión.</h2>
    <?php
}

}
