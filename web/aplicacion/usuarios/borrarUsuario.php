<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

//controlador
$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado el usuario");
    exit;
}
if(!$acceso->puedePermiso(3)){
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"],
    ["TEXTO" => "borrar usuario", "ENLACE" => "borrarUsuario.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from usuarios where cod_usuario=$id");
$fila = mysqli_fetch_assoc($consulta);

if(isset($_POST["borrar"])){
    if(mysqli_query($bd, "UPDATE usuarios set borrado='1' where cod_usuario=$id")){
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
    <h2>Datos del usuario a borrar</h2>
    <label for="nick">Nick:</label>
    <input type="text" name="nick" readonly value=<?= $f["nick"] ?>>
    <br><br>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" readonly value=<?= $f["nombre"] ?>>
    <br><br>

    <label for="nif">NIF:</label>
    <input type="text" id="nif" name="nif" readonly value=<?= $f["nif"] ?>>
    <br><br>

    <label for="direccion">Dirección:</label>
    <input type="text" name="direccion" readonly value=<?= $f["direccion"] ?>>
    <br><br>

    <label for="poblacion">Población:</label>
    <input type="text" name="poblacion" readonly value=<?= $f["poblacion"] ?>>
    <br><br>

    <label for="borrado">Borrado:</label>
    <input type="checkbox" disabled name="borrado" <?= $f["borrado"] ? "checked" : "" ?>>
    <br><br>

    <form method="post" onsubmit="return confirm('¿Seguro que deseas borrar este usuario?');">
        <input type="submit" name="borrar" value="Borrar">
    </form>

    <a href="index.php">Volver a usuarios</a>

<?php

}
