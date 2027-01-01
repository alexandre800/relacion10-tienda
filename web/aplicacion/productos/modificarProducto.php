<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");
include_once(dirname(__FILE__) . "/../../scripts/librerias/validacion.php");

$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado el producto");
    exit;
}
if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "productos", "ENLACE" => "index.php"],
    ["TEXTO" => "modificar producto", "ENLACE" => "modificarProducto.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from cons_productos where cod_producto=$id");
$fila = mysqli_fetch_assoc($consulta);

$consulta2 = mysqli_query($bd, "SELECT nombre, cod_categoria from categorias");
$categorias = [];
while ($fil = mysqli_fetch_assoc($consulta2)) {
    $categorias[] = $fil;
}

$fechaDat = DateTime::createFromFormat('Y-m-d', $fila["fecha_alta"]);
$fechaEsp = $fechaDat->format('d/m/Y');

$datos = [
    "nombre_categoria" => $fila["nombre_categoria"],
    "cod_producto" => $fila["cod_producto"],
    "cod_categoria" => $fila["cod_categoria"],
    "nombre" => $fila["nombre"],
    "fabricante" => $fila["fabricante"],
    "fecha_alta" => $fechaEsp,
    "unidades" => $fila["unidades"],
    "precio_base" => $fila["precio_base"],
    "iva" => $fila["iva"],
    "precio_iva" => $fila["precio_iva"],
    "precio_venta" => $fila["precio_venta"],
    "foto" => $fila["foto"],
    "borrado" => $fila["borrado"]
];
$errores = [];

//envío del formulario de inserción
if (isset($_POST["add"])) {

    //---------validaciones:

    //codigo categoría
    $codCat = $_POST["codCat"] ?? 0;
    $datos["cod_categoria"] = $codCat;

    //nombre
    $nombre = $_POST["nombre"] ?? "";
    $datos["nombre"] = $nombre;
    if ($nombre === "")
        $errores["nombre"] = "hace falta introducir el nombre";

    //fabricante
    $fabricante = $_POST["fabricante"] ?? "";
    $datos["fabricante"] = $fabricante;
    if ($fabricante === "")
        $errores["fabricante"] = "hace falta introducir el fabricante";

    //fecha alta
    $fechaAlta = $_POST["fechaAlta"] ?? "";
    $datos["fecha_alta"]=$fechaAlta;
    if (!validaFecha($fechaAlta, "29/2/2010"))
        $errores["fechaAlta"] = "fecha no válida";
    else{
        $fecha1 = DateTime::createFromFormat('d/m/Y', $fechaAlta);
        $fechaHoy = new DateTime();
        if($fecha1>$fechaHoy){
            $errores["fechaAlta"] = "no puede ser mayor a la fecha de hoy";
        }
    }

    //unidades
    $unidades = $_POST["unidades"] ?? "";
    $datos["unidades"] = $unidades;
    if ($unidades < 0)
        $errores["unidades"] = "debe ser un número positivo";

    //precio base
    $precioBase = $_POST["precioBase"] ?? "-";
    //$precioBase = floatval($precioBase);
    $datos["precio_base"] = $precioBase;
    if (!is_numeric($precioBase))
        $errores["precioBase"] = "debe ser un número";
    elseif ($precioBase < 0)
        $errores["precioBase"] = "debe ser un número positivo";
    $datos["precio_base"] = $precioBase;

    //iva
    $iva = $_POST["iva"] ?? "-";
    //$iva=intval($iva);
    $datos["iva"] = $iva;
    if (!is_numeric($iva))
        $errores["iva"] = "debe ser un número";
    elseif ($iva < 0 || $iva > 21)
        $errores["iva"] = "debe estar entre 0 y 21";

    //foto
    $foto = $_FILES["foto"];
    $nomFoto = "";
    if ($foto["error"] === 4)
        $datos["foto"] = "producto.png";
    else {

        $carac = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

        for ($i = 0; $i < 20; $i++) {
            $nomFoto .= $carac[mt_rand(0, 60)];
        }
        $nomFoto .= ".jpg";

        // Ruta donde guardar la imagen
        $rutaDestino = "../../imagenes/fotos/productos/" . $nomFoto;
        if (!move_uploaded_file($foto["tmp_name"], $rutaDestino)) {
            $errores["imagen"]="no se ha podido mover la imagen";
        }

        $datos["foto"] = $nomFoto;
    }



    //si no hay errores, se modifica el producto
    if (!$errores) {

        //precio iva
        $precioIva = $precioBase * $iva / 100;

        //precio venta
        $precioVenta = $precioBase + $precioIva;

        $fechaDate = DateTime::createFromFormat('d/m/Y', $fechaAlta);
        $fechaSQL = $fechaDate->format('Y-m-d');

        if (mysqli_query($bd, "UPDATE productos
                set cod_categoria='{$codCat}', nombre='{$nombre}', 
                fabricante='{$fabricante}', 
                fecha_alta='{$fechaSQL}', unidades='{$unidades}',
                precio_base='{$precioBase}', iva='{$iva}',
                precio_iva='{$precioIva}', 
                precio_venta='{$precioVenta}', foto='{$datos["foto"]}'
                where cod_producto={$datos["cod_producto"]}")) {

            //redirige a productos
            header("location: index.php");
        } else { //página de error si falla el update
            paginaError("error en la modificación: " . mysqli_error($bd));
            exit;
        }
    }
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 10", $barra);
cuerpo($datos, $errores, $categorias); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $datos, array $errores, array $categorias)
{

?>

    <br><br>
    <h2>Datos del producto</h2>
    <form method="post" enctype="multipart/form-data">

        <label for="codCat">Categoría:</label>
        <select name="codCat">
            <?php
            foreach ($categorias as $categoria) {
                echo "<option value='{$categoria["cod_categoria"]}'";
                if ($categoria["nombre"] === $datos["nombre_categoria"])
                    echo " selected";
                echo ">{$categoria["nombre"]}</option>";
            }
            ?>
        </select>
        <br><br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value=<?= $datos["nombre"] ?? "" ?>>
        <?php
        if (isset($errores["nombre"])) {
            echo "<span style='color:red'>{$errores["nombre"]}</span>";
        }
        ?>
        <br><br>

        <label for="fabricante">Fabricante:</label>
        <input type="text" name="fabricante" value=<?= $datos["fabricante"] ?? "" ?>>
        <?php
        if (isset($errores["fabricante"])) {
            echo "<span style='color:red'>{$errores["fabricante"]}</span>";
        }
        ?>
        <br><br>

        <label for="fechaAlta">Fecha alta:</label>
        <input type="text" name="fechaAlta" value=<?= $datos["fecha_alta"] ?? "" ?>>
        <?php
        if (isset($errores["fechaAlta"])) {
            echo "<span style='color:red'>{$errores["fechaAlta"]}</span>";
        }
        ?>
        <br><br>

        <label for="unidades">Unidades:</label>
        <input type="number" name="unidades" value=<?= $datos["unidades"] ?? "" ?>>
        <?php
        if (isset($errores["unidades"])) {
            echo "<span style='color:red'>{$errores["unidades"]}</span>";
        }
        ?>
        <br><br>

        <label for="precioBase">Precio base:</label>
        <input type="text" name="precioBase" value=<?= $datos["precio_base"] ?? "" ?>>
        <?php
        if (isset($errores["precioBase"])) {
            echo "<span style='color:red'>{$errores["precioBase"]}</span>";
        }
        ?><br><br>

        <label for="iva">Iva:</label>
        <input type="text" name="iva" value=<?= $datos["iva"] ?? "" ?>>
        <?php
        if (isset($errores["iva"])) {
            echo "<span style='color:red'>{$errores["iva"]}</span>";
        }
        ?><br><br>

        <label for="precioIva">Precio iva:</label>
        <input type="number" readonly name="precioIva" value=<?= $datos["precio_iva"] ?? "" ?>>
        <br><br>

        <label for="precioVenta">Precio venta:</label>
        <input type="number" readonly name="precioVenta" value=<?= $datos["precio_venta"] ?? "" ?>>
        <br><br>

        <label for="borrado">Borrado:</label>
        <input type="checkbox" name="borrado" value=1 disabled
            <?= $datos["borrado"] ? "checked" : "" ?>>
        <br><br>

        <label for="foto">Foto:</label>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <input type="submit" name="add" value="Modificar">

    </form>

    <a href="index.php">Volver a productos</a>

<?php

}
