<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

//controlador
$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado el usuario");
    exit;
}
if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "página principal", "ENLACE" => "../principal/index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"],
    ["TEXTO" => "ver usuario", "ENLACE" => "verUsuario.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from usuarios where cod_usuario=$id");
$fila = mysqli_fetch_assoc($consulta);

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 9", $barra);
cuerpo($fila, $acceso); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f, Acceso $acceso)
{

?>
    <br><br>
    <h2>Datos del usuario</h2>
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

    <label for="provincia">Provincia:</label>
    <input type="text" name="provincia" readonly value=<?= $f["provincia"] ?>>
    <br><br>

    <label for="cp">Código Postal:</label>
    <input type="text" name="cp" readonly value=<?= $f["CP"] ?>>
    <br><br>

    <label for="fecha_nacimiento">Fecha de nacimiento:</label>
    <input type="date" name="fecha_nacimiento" readonly value=<?= $f["fecha_nacimiento"] ?>>
    <br><br>

    <label for="borrado">Borrado:</label>
    <input type="checkbox" disabled name="borrado" <?= $f["borrado"] ? "checked" : "" ?>>
    <br><br>

    <label for="foto">Foto:</label>
    <img src='../../imagenes/fotos/<?= $f["foto"] ?>'>
    <br><br>

    <?php

    if ($acceso->puedePermiso(3)) { ?>
        <form action="modificarUsuario.php">
            <input type="hidden" name="id" value="<?php echo $f['cod_usuario']; ?>">
            <input type="submit" name="modificar" value="Modificar">
        </form>
        <form action="borrarUsuario.php" method="get">
            <input type="hidden" name="id" value="<?php echo $f['cod_usuario']; ?>">
            <input type="submit" name="borrar" value="Borrar">
        </form>
    <?php
    }
    ?>

    <br><a href="index.php">Volver a usuarios</a>

<?php

}
