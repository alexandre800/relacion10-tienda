<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "productos", "ENLACE" => "index.php"]
];

//controlador
$consulta = mysqli_query($bd, "SELECT * from cons_productos");
$filas = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $filas[] = $fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 10", $barra);
cuerpo($filas); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f)
{

?>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>fabricante</th>
                <th>unidades</th>
                <th>precio base</th>
                <th>iva</th>
                <th>precio iva</th>
                <th>precio venta</th>
                <th>categoria</th>
                <th>fecha alta</th>
                <th>borrado</th>
                <th>foto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($f as $fila) {
                $pBase=number_format($fila["precio_base"], 2, ',', '.');
                $pIva=number_format($fila["precio_iva"], 2, ',', '.');
                $pVenta=number_format($fila["precio_venta"], 2, ',', '.');

                echo "<tr>";
                echo "<td>{$fila["nombre"]}</td>";
                echo "<td>{$fila["fabricante"]}</td>";
                echo "<td>{$fila["unidades"]}</td>";
                echo "<td>{$pBase}€</td>";
                echo "<td>{$fila["iva"]}%</td>";
                echo "<td>{$pIva}€</td>";
                echo "<td>{$pVenta}€</td>";
                echo "<td>{$fila["nombre_categoria"]}</td>";

                $fecha = DateTime::createFromFormat("Y-m-d", $fila["fecha_alta"]);
                echo "<td>" . $fecha->format("d/m/Y") . "</td>";

                echo $fila["borrado"] ? "<td>Sí</td>" : "<td>No</td>";

                echo "<td><img src='../../imagenes/fotos/productos/{$fila['foto']}'
                style='width:60px; height:60px;'></td>";

                echo "<td><a href='modificarProducto.php?id={$fila["cod_producto"]}'>Modificar</a>
                        <a href='borrarProducto.php?id={$fila["cod_producto"]}'>Borrar</a></td>";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>

    <form action="nuevoProducto.php">
        <input type="submit" name="add" value="Añadir producto">
    </form>

<?php

}
