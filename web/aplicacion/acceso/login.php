<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra = [
    ["TEXTO" => "Inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "Relación 8", "ENLACE" => "../principal/index.php"],
    ["TEXTO" => "Inicio sesión", "ENLACE" => "login.php"]
];

// Mensaje de error a mostrar en caso necesario
$error = "";

// Procesamiento del formulario de inicio de sesión
if (isset($_POST["registrar"])) {

    $nick = $_POST["nick"] ?? "";
    $passwd = $_POST["passwd"] ?? "";

    // Comprueba si el usuario y contraseña son válidos
    if ($acl->esValido($nick, $passwd)) {

        //necesitamos el codigo del usuario antes de registrarlo
        $codUsuario = $acl->getCodUsuario($nick);
        if ($acceso->registrarUsuario(
            $nick,
            $acl->getNombre($codUsuario),
            $acl->getPermisos($codUsuario)
        )) {//si no hay fallos, devuelve a index
            header("location: ../principal/index.php");
        } else
            $error = "Fallo al registrar el usuario";
    } else
        $error = "El usuario o la contraseña no son válidas";

}

//vista
inicioCabecera("RELACION 8");
cabecera();
finCabecera();
inicioCuerpo("Relación 8", $barra);
cuerpo($error);
finCuerpo();

function cabecera() {}

function cuerpo($error)
{

    if ($error !== "") {
?><h2 style="color: red">Error: <?php echo $error; ?></h2><?php
                                                            }

                                                                ?>

    <!--formulario para iniciar sesión-->
    <form action="" method="post">

        Nombre de usuario: <input type="text" name="nick"><br>
        Contraseña: <input type="password" name="passwd">
        <input type="submit" name="registrar" value="Registrar"><br><br>

    </form>

<?php
}
