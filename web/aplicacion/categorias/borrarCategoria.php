<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

//controlador
$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado la categoría");
    exit;
}
if(!$acceso->puedePermiso(2)){
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "categorías", "ENLACE" => "index.php"],
    ["TEXTO" => "borrar categoría", "ENLACE" => "borrarCategoria.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from categorias where cod_categoria=$id");
$fila = mysqli_fetch_assoc($consulta);

if(isset($_POST["borrar"])){
    if(mysqli_query($bd, "UPDATE categorias set borrado='1' where cod_categoria=$id")){
        $acl->setBorrado($id, true);
        header("location: index.php");
    }else{
        paginaError("Error en el borrado");
        exit;
    }
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 10", $barra);
cuerpo($fila); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f)
{

?>
    <br><br>
    <h2>Datos de la categoría a borrar</h2>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" readonly value=<?= $f["nombre"] ?>>
    <br><br>

    <label for="descripcion">Descripción:</label>
    <input type="text" name="descripcion" readonly value=<?= $f["descripcion"] ?>>
    <br><br>

    <label for="borrado">Borrado:</label>
    <input type="checkbox" disabled name="borrado" <?= $f["borrado"] ? "checked" : "" ?>>
    <br><br>

    <form method="post" onsubmit="return confirm('¿Seguro que deseas borrar esta categoría?');">
        <input type="submit" name="borrar" value="Borrar">
    </form>

    <a href="index.php">Volver a categorías</a>

<?php

}
