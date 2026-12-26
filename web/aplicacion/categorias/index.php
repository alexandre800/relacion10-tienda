<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

if (!$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "categorias", "ENLACE" => "index.php"]
];

//controlador
$consulta = mysqli_query($bd, "SELECT * from categorias");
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
                <th>descripción</th>
                <th>borrado</th>
                <th>acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($f as $fila) {
                echo "<tr>";
                echo "<td>{$fila["nombre"]}</td>";
                echo "<td>{$fila["descripcion"]}</td>";
                echo $fila["borrado"] ? "<td>Sí</td>" : "<td>No</td>";

                echo "<td><a href='modificarCategoria.php?id={$fila["cod_categoria"]}'>Modificar</a>
                        <a href='borrarCategoria.php?id={$fila["cod_categoria"]}'>Borrar</a></td>";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>

    <form action="nuevaCategoria.php">
        <input type="submit" name="add" value="Añadir categoría">
    </form>

<?php

}
