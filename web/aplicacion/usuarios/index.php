<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

if(!$acceso->puedePermiso(2)){
    paginaError("No tiene permisos necesarios para acceder a esta página");
    exit;
}

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "página principal", "ENLACE" => "../principal/index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"]
];

//controlador
$consulta=mysqli_query($bd, "SELECT * from usuarios");
$filas=[];
while($fila = mysqli_fetch_assoc($consulta)){
    $filas[]=$fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 9", $barra);
cuerpo($filas); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f){

    ?> 
        <br><br>
        <table>
            <thead>
                <tr>
                    <th>nick</th>
                    <th>nombre</th>
                    <th>nif</th>
                    <th>direccion</th>
                    <th>poblacion</th>
                    <th>provincia</th>
                    <th>CP</th>
                    <th>fecha nacimiento</th>
                    <th>borrado</th>
                    <th>foto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($f as $fila){
                    echo "<tr>";
                    echo "<td>{$fila["nick"]}</td>";
                    echo "<td>{$fila["nombre"]}</td>";
                    echo "<td>{$fila["nif"]}</td>";
                    echo "<td>{$fila["direccion"]}</td>";
                    echo "<td>{$fila["poblacion"]}</td>";
                    echo "<td>{$fila["provincia"]}</td>";
                    echo "<td>{$fila["CP"]}</td>";

                    $fecha=DateTime::createFromFormat("Y-m-d",$fila["fecha_nacimiento"]);
                    echo "<td>".$fecha->format("d/m/Y")."</td>";

                    echo $fila["borrado"] ? "<td>Sí</td>" : "<td>No</td>";
                    echo "<td><img src='../../imagenes/fotos/{$fila["foto"]}'></td>";
                    echo "<td><a href='verUsuario.php?id={$fila["cod_usuario"]}'>Ver</a>
                        <a href='modificarUsuario.php?id={$fila["cod_usuario"]}'>Modificar</a>
                        <a href='borrarUsuario.php?id={$fila["cod_usuario"]}'>Borrar</a></td>";
                    echo "</tr>".PHP_EOL;
                }
                ?>
            </tbody>
        </table>

        <form action="nuevoUsuario.php">
            <input type="submit" name="add" value="Añadir usuario">
        </form>

    <?php

}
