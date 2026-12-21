<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

//si no hemos iniciado sesión, muestra la página de error
if (!$acceso->hayUsuario()){
    paginaError("Inicie sesión para acceder a esta página");
    exit;
}//si no tenemos el permiso necesario, muestra la página de error
elseif(!$acceso->puedePermiso(1)){
    paginaError("No tiene el permiso para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "Inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "Relación 8", "ENLACE" => "index.php"],
    ["TEXTO" => "Personalizar", "ENLACE" => "personalizar.php"]
];

//recibe la información del formulario para cambiar los colores
if (isset($_POST["personalizar"])) {
    //si se ha enviado el formulario, las variables se actualizan
    //con los valores que le llegan
    $fondo = $_POST["colorFondo"];
    $texto = $_POST["colorTexto"];

    //se guardan en dos cookies
    setcookie("fondo", $fondo, time() + 24 * 60 * 60);
    setcookie("texto", $texto, time() + 24 * 60 * 60);
} else {
    //si no se ha enviado, se obtiene el valor de las cookies,
    //y si las cookies no están definidas, valores por defecto 
    $fondo = $_COOKIE['fondo'] ?? 'white';
    $texto = $_COOKIE['texto'] ?? 'black';
}

//vista
inicioCabecera("RELACION 8");
cabecera($fondo, $texto);
finCabecera();
inicioCuerpo("Relación 8", $barra);
cuerpo($fondo, $texto);
finCuerpo();

/**
 * Pone en la etiqueta style de la cabecera de todas las páginas
 * el color de texto y fondo de las variables $texto y $fondo
 *
 * @param string $fondo
 * @param string $texto
 * @return void
 */
function cabecera(string $fondo, string $texto)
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

function cuerpo($fondo, $texto)
{

?>

    <!--formulario para cambiar colores-->
    <form action="" method="post">

        Color del texto:
        <select name="colorTexto">
            <?php
            foreach (COLORESTEXTO as $clave => $color) {
                echo "<option value='$color' " .
                    (($texto == $color) ? "selected" : "")
                    . ">$clave</option>";
            }
            ?>
        </select>
        <br><br>

        Color del fondo:
        <select name="colorFondo">
            <?php
            foreach (COLORESFONDO as $clave => $color) {
                echo "<option value='$color' " .
                    (($fondo == $color) ? "selected" : "")
                    . ">$clave</option>";
            }
            ?>
        </select>
        <br><br>

        <input type="submit" name="personalizar" value="Personalizar">

    </form>

<?php
}
