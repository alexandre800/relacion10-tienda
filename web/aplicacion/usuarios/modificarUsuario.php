<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");
include_once(dirname(__FILE__) . "/../../scripts/librerias/validacion.php");

$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado el usuario");
    exit;
}
if (!$acceso->puedePermiso(3)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"],
    ["TEXTO" => "modificar usuario", "ENLACE" => "modificarUsuario.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from usuarios where cod_usuario=$id");
$fila = mysqli_fetch_assoc($consulta);

$datos = [
    "cod_usuario" => $fila["cod_usuario"],
    "nick" => $fila["nick"],
    "nombre" => $fila["nombre"],
    "nif" => $fila["nif"],
    "passwd" => "",
    "codRole" => $acl->getUsuarioRole($fila["cod_usuario"]),
    "direccion" => $fila["direccion"],
    "poblacion" => $fila["poblacion"],
    "borrado" => $fila["borrado"]
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //---------validaciones:
    $codUsu = $fila["cod_usuario"];

    //nick
    $nick = $fila["nick"];

    //nombre
    $nombre = $_POST["nombre"] ?? "";
    $datos["nombre"] = $nombre;
    if ($nombre === "")
        $errores["nombre"] = "hace falta introducir el nombre";
    elseif (!validaCadena($nombre, 50, ""))
        $errores["nombre"] = "debe tener menos de 50 caracteres";

    //nif
    $nif = $_POST["nif"] ?? "";
    $datos["nif"] = $nif;
    if ($nif === "")
        $errores["nif"] = "hace falta introducir el nif";
    elseif (!validaExpresion($nif, "/^[0-9]{8}[A-Z]$/", ""))
        $errores["nif"] = "dni no válido (debe tener 8 números y una letra)";

    //contraseña
    $passwd = $_POST["passwd"] ?? "";
    if ($passwd === "")
        $errores["passwd"] = "hace falta introducir la contraseña";

    //role
    $codRole = $_POST["codRole"] ?? 0;
    $datos["codRole"] = $codRole;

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

    //borrado
    $borrado = isset($_POST["borrado"]) ? 1 : 0;
    $datos["borrado"] = $borrado;

    //si no hay errores, se modifica el usuario
    if (!$errores) {
        if (mysqli_query($bd, "UPDATE usuarios
                set nick='{$nick}', nombre='{$nombre}', nif='{$nif}', 
                direccion='{$direccion}', poblacion='{$poblacion}',
                borrado='{$borrado}'
                where cod_usuario={$datos["cod_usuario"]}")) {

            $acl->setNombre($codUsu, $nombre);
            $acl->setContrasenia($codUsu, $passwd);
            $acl->setBorrado($codUsu, $borrado);
            $acl->setUsuarioRole($codUsu, $codRole);

            //redirige a usuarios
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
cuerpo($datos, $errores, $acl); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $datos, array $errores, ACLBD $acl)
{

?>

    <br><br>
    <h2>Datos del usuario</h2>
    <form method="post" enctype="multipart/form-data">
        <label for="nick">Nick:</label>
        <input type="text" readonly name="nick" value=<?= $datos["nick"] ?? "" ?>>
        <?php
        if (isset($errores["nick"])) {
            echo "<span style='color:red'>{$errores["nick"]}</span>";
        }
        ?>
        <br><br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value=<?= $datos["nombre"] ?? "" ?>>
        <?php
        if (isset($errores["nombre"])) {
            echo "<span style='color:red'>{$errores["nombre"]}</span>";
        }
        ?>
        <br><br>

        <label for="nif">NIF:</label>
        <input type="text" id="nif" name="nif" value=<?= $datos["nif"] ?? "" ?>>
        <?php
        if (isset($errores["nif"])) {
            echo "<span style='color:red'>{$errores["nif"]}</span>";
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

        <label for="codRole">Rol:</label>
        <select id="codRole" name="codRole">
            <?php
            foreach ($acl->dameRoles() as $clave => $valor) {
                echo "<option value='{$clave}'";
                if($acl->getUsuarioRole($datos["cod_usuario"]))
                    echo " selected";
                echo ">{$valor}</option>";
            }
            ?>
        </select>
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
        <label for="borrado">Borrado:</label>
        <input type="checkbox" name="borrado" value=1 disabled
            <?= $datos["borrado"] ? "checked" : "" ?>>
        <br><br>

        <input type="submit" name="add" value="Modificar">

    </form>

    <a href="index.php">Volver a usuarios</a>

<?php

}
