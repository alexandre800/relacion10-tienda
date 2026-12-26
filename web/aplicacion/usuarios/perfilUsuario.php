<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");
include_once(dirname(__FILE__) . "/../../scripts/librerias/validacion.php");

$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado el usuario");
    exit;
}
if (!$acceso->hayUsuario()) {
    paginaError("Inicie sesión para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "mi perfil", "ENLACE" => "perfilUsuario.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from usuarios where cod_usuario=$id");
$fila = mysqli_fetch_assoc($consulta);

$datos = [
    "cod_usuario" => $fila["cod_usuario"],
    "nombre" => $fila["nombre"],
    "passwd" => "",
    "direccion" => $fila["direccion"],
    "poblacion" => $fila["poblacion"]
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //---------validaciones:
    $codUsu = $fila["cod_usuario"];

    //nombre
    $nombre = $_POST["nombre"] ?? "";
    $datos["nombre"] = $nombre;
    if ($nombre === "")
        $errores["nombre"] = "hace falta introducir el nombre";
    elseif (!validaCadena($nombre, 50, ""))
        $errores["nombre"] = "debe tener menos de 50 caracteres";

    //contraseña
    $passwd = $_POST["passwd"] ?? "";
    if ($passwd === "")
        $errores["passwd"] = "hace falta introducir la contraseña";

    //direccion
    $direccion = $_POST["direccion"] ?? "";
    $datos["direccion"] = $direccion;
    if ($direccion === "")
        $errores["direccion"] = "hace falta introducir la dirección";
    elseif (!validaCadena($direccion, 50, ""))
        $errores["direccion"] = "debe tener menos de 50 caracteres";

    //poblacion
    $poblacion = $_POST["poblacion"] ?? "";
    $datos["poblacion"] = $poblacion;
    if ($poblacion === "")
        $errores["poblacion"] = "hace falta introducir la población";
    elseif (!validaCadena($poblacion, 30, ""))
        $errores["poblacion"] = "debe tener menos de 30 caracteres";

    //si no hay errores, se modifica el usuario
    if (!$errores) {
        if (mysqli_query($bd, "UPDATE usuarios
                set nombre='{$nombre}', 
                direccion='{$direccion}', poblacion='{$poblacion}'
                where cod_usuario={$datos["cod_usuario"]}")) {

            $acl->setNombre($codUsu, $nombre);
            $acl->setContrasenia($codUsu, $passwd);

            //redirige a la página principal
            header("location: ../../index.php");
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
    <h2>Datos del usuario</h2>
    <form method="post" enctype="multipart/form-data">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value=<?= $datos["nombre"] ?? "" ?>>
        <?php
        if (isset($errores["nombre"])) {
            echo "<span style='color:red'>{$errores["nombre"]}</span>";
        }
        ?>
        <br><br>

        <label for="passwd">Contraseña:</label>
        <input type="text" id="passwd" name="passwd" value=<?= $datos["passwd"] ?? "" ?>>
        <?php
        if (isset($errores["passwd"])) {
            echo "<span style='color:red'>{$errores["passwd"]}</span>";
        }
        ?>
        <br><br>

        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" value=<?= $datos["direccion"] ?? "" ?>>
        <?php
        if (isset($errores["direccion"])) {
            echo "<span style='color:red'>{$errores["direccion"]}</span>";
        }
        ?>
        <br><br>

        <label for="poblacion">Población:</label>
        <input type="text" name="poblacion" value=<?= $datos["poblacion"] ?? "" ?>>
        <?php
        if (isset($errores["poblacion"])) {
            echo "<span style='color:red'>{$errores["poblacion"]}</span>";
        }
        ?><br><br>

        <input type="submit" name="add" value="Modificar">

    </form>

    <a href="../../index.php">Volver a la página principal</a>

<?php

}
