<?php
include_once(dirname(__FILE__) . "/cabecera.php");
include_once(dirname(__FILE__) . "/aplicacion/config/acceso_bd.php");

$barra = [
    ["TEXTO" => "Tienda", "ENLACE" => "index.php"]
];

//si se pulsa el botón de iniciar sesión, redirige a login.php 
if (isset($_POST["login"])) {
    header("location: /aplicacion/acceso/login.php");
}
//si se pulsa el botón de cerrar sesión, redirige a logout.php 
if (isset($_POST["logout"])) {
    header("location: /aplicacion/acceso/logout.php");
}

$consulta = mysqli_query($bd, "SELECT * from cons_productos");
$productos = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $productos[] = $fila;
}

//si se pulsa el botón de productos, redirige a productos.php 
if (isset($_POST["productos"])) {
    header("location: /aplicacion/productos/index.php");
}
if (isset($_POST["categorias"])) {
    header("location: /aplicacion/categorias/index.php");
}
if (isset($_POST["usuarios"])) {
    header("location: /aplicacion/usuarios/index.php");
}
if (isset($_POST["perfil"])) {
    $codUsu = $acl->getCodUsuario($acceso->getNick());
    header("location: /aplicacion/usuarios/perfilUsuario.php?id={$codUsu}");
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relación 10", $barra);
cuerpo($acceso, $productos, $bd); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(Acceso $acceso, array $productos, mixed $bd)
{

?>

    <!--solo en index.php, se puede iniciar o cerrar sesión-->
    <form action="" method="post">
        <input type="submit" name="login" value="Iniciar sesión">
        <input type="submit" name="logout" value="Cerrar sesión">
    </form>

    <h1>Tienda</h1>
    <form action="" method="post">
    <?php

    if ($acceso->hayUsuario()) {
        echo "<input type='submit' name='perfil' value='Mi perfil'>";
    }
    if ($acceso->puedePermiso(1)) {
        echo "<input type='submit' name='compras' value='Mis compras'>";
        echo "<input type='submit' name='cesta' value='Cesta de la compra'>";
    }
    if ($acceso->puedePermiso(2)) {
        echo "<input type='submit' name='productos' value='Productos'>";
        echo "<input type='submit' name='categorias' value='Categorías'>";
    }
    if ($acceso->puedePermiso(3)) {
        echo "<input type='submit' name='usuarios' value='Usuarios'>";
    }

    echo "</form><div class=\"tarjetas\">";

    foreach ($productos as $prod) {
        if (!$prod["borrado"]) {

            $consulta2 = mysqli_query($bd, "SELECT nombre, borrado from categorias
                where nombre ='{$prod["nombre_categoria"]}'");
            $categorias = [];
            while ($fila = mysqli_fetch_assoc($consulta2)) {
                $categorias[] = $fila;
            }

            foreach($categorias as $categoria){
                if($prod["nombre_categoria"] === $categoria["nombre"]){
                    if(!$categoria["borrado"])
                        mostrarProducto($prod, $acceso);
                }
            }

        }
    }

    echo "</div>";
}

function mostrarProducto(array $prod, Acceso $acceso){
    echo "<div class='tarjeta'>";

            $fecha = DateTime::createFromFormat('Y-m-d', $prod["fecha_alta"]);
            $fechaDMY = $fecha->format("d/m/Y");

            echo "<img src='imagenes/fotos/productos/{$prod['foto']}' 
                style='width:60px; height:60px;'>" .
                "<h2>{$prod['nombre']} - categoría: {$prod['nombre_categoria']}</h2>" .
                "Fabricante: " . $prod['fabricante'] . "<br>" .
                "Disponibles: " . $prod["unidades"] . "<br>" .
                "Fecha de alta: " . $fechaDMY . "<br>" .
                "Precio: " . number_format($prod["precio_venta"], 2, ',', '.') . "€ <br>";

            echo "<select name='selecUds'>";
            $uds = $prod["unidades"];
            for ($i = 1; $i <= $uds; $i++) {
                echo "<option>{$i}</option>";
            }
            echo "</select><button name='comprar' ";
            echo ($acceso->puedePermiso(1)) ? "" : "disabled=true";
            echo ">Comprar</button>";

            echo "</div>";
}