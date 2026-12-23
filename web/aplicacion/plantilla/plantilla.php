<?php

/**
 * Muestra una página de error con un mensaje personalizado como
 * parámetro, perfecta para mostrar cuando no tenemos acceso a
 * ciertas páginas
 *
 * @param [type] $mensaje
 * @return void
 */
function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("PRACTICA");
    finCabecera();
    inicioCuerpo("ERROR", []);
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";

    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}

function inicioCuerpo($cabecera, array $ubicacion)
{
    global $acceso;

?>

    <body>
        <div id="documento">

            <header>
                <h1 id="titulo"><a href="../../index.php"><img src="../../imagenes/home.png"></a> <?php echo $cabecera; ?></h1>
            </header>

            <div id="barraLogin">
                <!--muestra el nick del usuario validado en todas las páginas-->
                <h3>Sesión iniciada: <?php
                    if (isset($_SESSION["acceso"]["validado"]) 
                        && $_SESSION["acceso"]["validado"] === true)
                        echo $_SESSION["acceso"]["nick"];
                    else
                        echo "No"; ?></h3>
            </div>

            <div id="barraMenu">
                <ul>
                    <li><a href="../../index.php">Inicio</a></li>
                    <!-- <li><a href="../principal/index.php">Página principal</a></li> -->
                    <!-- <?php
                    if (isset($_SESSION["acceso"]["validado"]) 
                        && $_SESSION["acceso"]["validado"] === true)
                        echo "<li><a href='../usuarios/index.php'>Usuarios</a></li>";
                    ?> -->
                </ul>

            </div>

            <div id="barraUbicacion">
                <?php

                foreach ($ubicacion as $elemento) {

                    echo "&nbsp;&nbsp;>&nbsp;&nbsp;";
                    if (isset($elemento["ENLACE"]))
                        echo "<a href='{$elemento["ENLACE"]}' >";

                    echo $elemento["TEXTO"];
                    if (isset($elemento["ENLACE"]))
                        echo "</a>";
                }

                ?>
            </div>

        <?php
    }

    function finCuerpo()
    {
        ?>
            <br />
            <br />
        </div>
        <footer>
            <hr width="90%" />
            <div>
                &copy; Copyright by Alexandre López
            </div>
        </footer>
        </div>
    </body>

    </html>
<?php
    }
