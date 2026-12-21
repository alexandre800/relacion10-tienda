<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "Relación 10", "ENLACE" => "index.php"],
];

//si se pulsa el botón de iniciar sesión, redirige a login.php 
if (isset($_POST["login"])) {
    header("location: ../acceso/login.php");
}
//si se pulsa el botón de cerrar sesión, redirige a logout.php 
if (isset($_POST["logout"])) {
    header("location: ../acceso/logout.php");
}

//controlador
$visitas = 0;
if (isset($_COOKIE['visitas'])) {
    //aumenta el número de visitas cada vez que se entre a index
    $visitas = $_COOKIE['visitas'] + 1;
} else {
    $visitas = 1;
}
//guarda el contador en la cookie visitas
setcookie('visitas', $visitas);

//se guardan los valores de las cookies con los colores
//en variables
$fondo = $_COOKIE['fondo'] ?? 'white';
$texto = $_COOKIE['texto'] ?? 'black';

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera($fondo, $texto);
finCabecera();
inicioCuerpo("Relación 8", $barra);
cuerpo($visitas); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera($fondo, $texto)
{
?>
    <style>
        body {
            color: <?= $texto ?>;
        }

        #documento {
            background-color: <?= $fondo ?>;
        }
    </style>
<?php
}

//vista
function cuerpo($contVisitas)
{

?>

    <!--solo en index.php, se puede iniciar o cerrar sesión-->
    <form action="" method="post">
        <input type="submit" name="login" value="Iniciar sesión">
        <input type="submit" name="logout" value="Cerrar sesión">
    </form>

    <h2>Relación 8</h2>
<?php
    echo "El usuario ha entrado {$contVisitas} veces a la página";
    ?>
    <br><a href="personalizar.php">Personalizar colores</a>
    <br><a href="../texto/verTextos.php">Ver textos</a>

    <h2>Relación 9</h2>
    <a href="../usuarios/index.php">Usuarios</a>
<?php

}
?>