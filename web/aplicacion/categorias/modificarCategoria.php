<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado la categoría");
    exit;
}
if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "categorías", "ENLACE" => "index.php"],
    ["TEXTO" => "modificar categoría", "ENLACE" => "modificarCategoria.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from categorias where cod_categoria=$id");
$fila = mysqli_fetch_assoc($consulta);

$datos = [
    "cod_categoria" => $fila["cod_categoria"],
    "nombre" => $fila["nombre"],
    "descripcion" => $fila["descripcion"],
    "borrado" => $fila["borrado"]
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //---------validaciones:
    $codCat = $fila["cod_categoria"];

    //nombre
    $nombre = $_POST["nombre"] ?? "";
    $datos["nombre"] = $nombre;
    if ($nombre === "")
        $errores["nombre"] = "hace falta introducir el nombre";

    //descripcion
    $descripcion = $_POST["descripcion"] ?? "";
    $datos["descripcion"] = $descripcion;
    if ($descripcion === "")
        $errores["descripcion"] = "hace falta introducir la descripción";

    //borrado
    $borrado = isset($_POST["borrado"]) ? 1 : 0;
    $datos["borrado"] = $borrado;

    //si no hay errores, se modifica el usuario
    if (!$errores) {
        if (mysqli_query($bd, "UPDATE categorias
                set nombre='{$nombre}', 
                descripcion='{$descripcion}',
                borrado='{$borrado}'
                where cod_categoria={$datos["cod_categoria"]}")) {

            //redirige a categorías
            header("location: index.php");
        } else { //página de error si falla el update
            paginaError("error en la modificación");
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
    <h2>Datos de la categoría</h2>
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
        <br><br>
        
        <label for="borrado">Borrado:</label>
        <input type="checkbox" name="borrado" value=1 disabled
            <?= $datos["borrado"] ? "checked" : "" ?>>
        <br><br>

        <input type="submit" name="add" value="Modificar">

    </form>

    <a href="index.php">Volver a categorías</a>

<?php

}
