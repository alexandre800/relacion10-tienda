<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

//controlador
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
    ["TEXTO" => "borrar producto", "ENLACE" => "borrarProducto.php?id={$id}"]
];

$consulta = mysqli_query($bd, "SELECT * from cons_productos where cod_producto=$id");
$fila = mysqli_fetch_assoc($consulta);

$fechaDat = DateTime::createFromFormat('Y-m-d', $fila["fecha_alta"]);
$fechaEsp = $fechaDat->format('d/m/Y');

$datos = [
    "nombre_categoria" => $fila["nombre_categoria"],
    "nombre" => $fila["nombre"],
    "fabricante" => $fila["fabricante"],
    "fecha_alta" => $fechaEsp,
    "unidades" => $fila["unidades"],
    "precio_base" => $fila["precio_base"],
    "iva" => $fila["iva"],
    "precio_iva" => $fila["precio_iva"],
    "precio_venta" => $fila["precio_venta"],
    "foto" => $fila["foto"]
];


if (isset($_POST["borrar"])) {
    if (mysqli_query($bd, "UPDATE productos set borrado=1 where cod_producto=$id")) {
        header("location: index.php");
    } else {
        paginaError("Error en el borrado". mysqli_error($bd));
        exit;
    }
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 10", $barra);
cuerpo($datos); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $datos)
{

?>
    <br><br>
    <h2>Datos del producto a borrar</h2>

    <label for="nomCat">Categoría:</label>
    <input type="text" readonly name="nomCat" 
    value=<?= $datos["nombre_categoria"] ?? "" ?>>
    <br><br>

    <label for="nombre">Nombre:</label>
    <input type="text" readonly name="nombre" value=<?= $datos["nombre"] ?? "" ?>>
    <br><br>

    <label for="fabricante">Fabricante:</label>
    <input type="text" readonly name="fabricante" value=<?= $datos["fabricante"] ?? "" ?>>
    <br><br>

    <label for="fechaAlta">Fecha alta:</label>
    <input type="text" readonly name="fechaAlta" value=<?= $datos["fecha_alta"] ?? "" ?>>
    <br><br>

    <label for="unidades">Unidades:</label>
    <input type="number" readonly name="unidades" value=<?= $datos["unidades"] ?? "" ?>>
    <br><br>

    <label for="precioBase">Precio base:</label>
    <input type="text" readonly name="precioBase" value=<?= $datos["precio_base"] ?? "" ?>>
    <br><br>

    <label for="iva">Iva:</label>
    <input type="text" readonly name="iva" value=<?= $datos["iva"] ?? "" ?>>
    <br><br>

    <label for="precioIva">Precio iva:</label>
    <input type="number" readonly name="precioIva" value=<?= $datos["precio_iva"] ?? "" ?>>
    <br><br>

    <label for="precioVenta">Precio venta:</label>
    <input type="number" readonly name="precioVenta" value=<?= $datos["precio_venta"] ?? "" ?>>
    <br><br>

    <label for="foto">Foto:</label>
    <img style="width:60px; height:60px;" src="../../imagenes/fotos/productos/<?= $datos["foto"] ?>">
    <br><br>

    <form method="post" onsubmit="return confirm('¿Seguro que deseas borrar este producto?');">
        <input type="submit" name="borrar" value="Borrar">
    </form>

    <a href="index.php">Volver a productos</a>

<?php

}
