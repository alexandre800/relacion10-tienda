<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "categorías", "ENLACE" => "index.php"],
    ["TEXTO" => "añadir categoría", "ENLACE" => "nuevaCategoria.php"]
];

$datos = [
    "nombre" => "",
    "descripcion" => ""
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //nombre
    $nombre = $_POST["nombre"] ?? "";
    $datos["nombre"] = $nombre;
    if ($nombre === "")
        $errores["nombre"] = "hace falta introducir el nombre";

    //direccion
    $descripcion = $_POST["descripcion"] ?? "";
    $datos["descripcion"] = $descripcion;
    if ($descripcion === "")
        $errores["descripcion"] = "hace falta introducir la descripción";

    //si no hay errores, se inserta el nuevo usuario
    if (!$errores) {

            if (mysqli_query($bd, "INSERT into categorias(nombre,
                descripcion) 
            values('{$nombre}', '{$descripcion}');")) {

                //redirige a usuarios
                header("location: index.php");
            } else { //página de error si falla el insert
                paginaError("error en la inserción");
                exit;
            }
    }
}


//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 10", $barra);
cuerpo($datos, $errores); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $datos, array $errores)
{

?>
    <br><br>
    <h2>Datos del nuevo usuario</h2>
    <form method="post">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value=<?= $datos["nombre"] ?? "" ?>>
        <?php
        if (isset($errores["nombre"])) {
            echo "<span style='color:red'>{$errores["nombre"]}</span>";
        }
        ?>
        <br><br>

        <label for="descripcion">Descripción:</label>
        <input type="text" name="descripcion" value=<?= $datos["descripcion"] ?? "" ?>>
        <?php
        if (isset($errores["descripcion"])) {
            echo "<span style='color:red'>{$errores["descripcion"]}</span>";
        }
        ?>

        <label for="add">
            <input type="submit" name="add" value="Insertar">
        </label>

    </form>

    <a href="index.php">Volver a categorías</a>

<?php

}
