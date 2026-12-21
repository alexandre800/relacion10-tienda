<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");
include_once(dirname(__FILE__) . "/../../scripts/librerias/validacion.php");

if (!$acceso->puedePermiso(2) || !$acceso->puedePermiso(3)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "página principal", "ENLACE" => "../principal/index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"],
    ["TEXTO" => "añadir usuario", "ENLACE" => "nuevoUsuario.php"]
];

$datos = [
    "nick" => "",
    "nombre" => "",
    "nif" => "",
    "passwd" => "",
    "codRole" => 0,
    "direccion" => "",
    "poblacion" => "",
    "provincia" => "",
    "CP" => "",
    "fecha_nacimiento" => "",
    "borrado" => false,
    "foto" => ""
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //---------validaciones:
    //nick
    $nick = $_POST["nick"] ?? "";
    $datos["nick"] = $nick;
    if ($nick === "")
        $errores["nick"] = "hace falta introducir el nick";
    elseif (!validaCadena($nick, 50, ""))
        $errores["nick"] = "debe tener menos de 50 caracteres";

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
    $datos["passwd"] = $passwd;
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

    //provincia
    $provincia = $_POST["provincia"] ?? "";
    $datos["provincia"] = $provincia;
    if ($provincia === "")
        $errores["provincia"] = "hace falta introducir la provincia";
    elseif (!validaCadena($provincia, 30, ""))
        $errores["provincia"] = "debe tener menos de 30 caracteres";

    //codigo postal
    $cp = $_POST["CP"] ?? "";
    $datos["CP"] = $cp;
    if ($cp === "")
        $errores["CP"] = "hace falta introducir el código postal";
    elseif (!validaExpresion($cp, "/^[0-9]{5}$/", "00000"))
        $errores["CP"] = "el código postal debe tener 5 dígitos";

    //fecha nacimiento
    $fecha_nacimiento = $_POST["fecha_nacimiento"] ?? "";
    $datos["fecha_nacimiento"] = $fecha_nacimiento;
    if ($fecha_nacimiento === "")
        $errores["fecha_nacimiento"] = "hace falta introducir la fecha de nacimiento";
    elseif (!validaFecha($fecha_nacimiento, ""))
        $errores["fecha_nacimiento"] = "fecha no válida (debe ser formato d/m/Y)";

    //borrado
    $borrado = isset($_POST["borrado"]) ? 1 : 0;
    $datos["borrado"] = $borrado;

    //foto
    $foto = $_FILES["foto"] ?? "";
    $nomFoto = "";
    if ($foto === "")
        $datos["foto"] = "user.png";
    else {

        $carac = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

        for ($i = 0; $i < 20; $i++) {
            $nomFoto .= $carac[mt_rand(0, 60)];
        }
        $nomFoto .= ".jpg";

        // Ruta donde guardar la imagen
        $rutaDestino = "../../imagenes/fotos/" . $nomFoto;

        // Crear una copia en la carpeta destino
        move_uploaded_file($foto["tmp_name"], $rutaDestino);

        $datos["foto"] = $nomFoto;
    }


    //si no hay errores, se inserta el nuevo usuario
    if (!$errores) {
        $fechaDate = DateTime::createFromFormat('d/m/Y', $fecha_nacimiento);
        $fechaSQL = $fechaDate->format('Y-m-d');

        if ($acl->anadirUsuario($nombre, $nick, $passwd, $codRole)) {

            if (mysqli_query($bd, "INSERT into usuarios(nick, nombre, nif, direccion,
                poblacion, provincia, CP, fecha_nacimiento, borrado, foto) 
            values('{$nick}', '{$nombre}', '{$nif}', '{$direccion}',
                '{$poblacion}', '{$provincia}', '{$cp}', 
                '{$fechaSQL}',
                '{$borrado}', '{$datos["foto"]}');")) {

                //redirige a verUsuario con el id del nuevo usuario
                //obtenido de la base de datos con la siguiente consulta
                $resul = mysqli_query($bd, "SELECT MAX(cod_usuario) as cod_usuario from usuarios;");
                $fila = mysqli_fetch_assoc($resul);
                header("location: verUsuario.php?id={$fila['cod_usuario']}");
            } else { //página de error si falla el insert
                paginaError("error en la inserción");
                exit;
            }
        } else { //página de error si falla el insert
            paginaError("error en la inserción");
            exit;
        }
    }
}

//$consulta = mysqli_query($bd, "SELECT * from usuarios where cod_usuario=$id");
//$fila = mysqli_fetch_assoc($consulta);

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 9", $barra);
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
    <h2>Datos del nuevo usuario</h2>
    <form method="post" enctype="multipart/form-data">
        <label for="nick">Nick:</label>
        <input type="text" name="nick" value=<?= $datos["nick"] ?? "" ?>>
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
        <input type="password" id="passwd" name="passwd" value=<?= $datos["passwd"] ?? "" ?>>
        <?php
        if (isset($errores["passwd"])) {
            echo "<span style='color:red'>{$errores["passwd"]}</span>";
        }
        ?>
        <br><br>

        <label for="codRole">Rol:</label>
        <select id="codRole" name="codRole">
            <?php 
            foreach($acl->dameRoles() as $clave=>$valor){
                echo "<option value='{$clave}'>{$valor}</option>";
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
        ?>
        <br><br>

        <label for="provincia">Provincia:</label>
        <input type="text" name="provincia" value=<?= $datos["provincia"] ?? "" ?>>
        <?php
        if (isset($errores["provincia"])) {
            echo "<span style='color:red'>{$errores["provincia"]}</span>";
        }
        ?>
        <br><br>

        <label for="cp">Código Postal:</label>
        <input type="text" name="CP" value=<?= $datos["CP"] ?? "" ?>>
        <?php
        if (isset($errores["CP"])) {
            echo "<span style='color:red'>{$errores["CP"]}</span>";
        }
        ?>
        <br><br>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="text" name="fecha_nacimiento" value=<?= $datos["fecha_nacimiento"] ?? "" ?>>
        <?php
        if (isset($errores["fecha_nacimiento"])) {
            echo "<span style='color:red'>{$errores["fecha_nacimiento"]}</span>";
        }
        ?>
        <br><br>

        <label for="borrado">Borrado:</label>
        <input type="checkbox" name="borrado" value=1 disabled
            <?= $datos["borrado"] ? "checked" : "" ?>>
        <br><br>

        <label for="foto">Foto:</label>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <label for="add">
            <input type="submit" name="add" value="Insertar">
        </label>

    </form>

    <a href="index.php">Volver a usuarios</a>

<?php

}
