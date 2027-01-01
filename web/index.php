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
if (isset($_POST["cargar"])) {
    header("location: /aplicacion/usuarios/index.php");
}
if (isset($_POST["descargar"])) {
    header("location: /aplicacion/usuarios/index.php");
}
if (isset($_POST["filtrar"])) {
    $_SESSION["nombreProd"] = $_POST["nombre"] ?? "";
    $_SESSION["nombreCat"] = $_POST["categoria"] ?? "todas";
    $_SESSION["borrado"] = isset($_POST["borrado"]) ? true : false;
}
if (isset($_POST["borrarFiltros"])) {
    unset($_SESSION["nombreProd"]);
    unset($_SESSION["nombreCat"]);
    unset($_SESSION["borrado"]);
}

if (isset($_SESSION["nombreProd"])){

    $nombre = $_SESSION["nombreProd"];
    $nombreCat = $_SESSION["nombreCat"];
    $borrado = $_SESSION["borrado"];

    $consulta = mysqli_query($bd, "SELECT * from cons_productos
    where " . ($borrado ? " 1" : " borrado=0") .
        ($nombre === "" ? "" : " and nombre='{$nombre}'") .
        ($nombreCat === "todas" ? "" : " and nombre_categoria='{$nombreCat}'"));

}else
    $consulta = mysqli_query($bd, "SELECT * from cons_productos where borrado=0");

$productos = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $productos[] = $fila;
}

$consulta2 = mysqli_query($bd, "SELECT nombre, cod_categoria from categorias");
$categorias = [];
while ($fila = mysqli_fetch_assoc($consulta2)) {
    $categorias[] = $fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relación 10", $barra);
cuerpo($acceso, $productos, $categorias, $bd); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(Acceso $acceso, array $productos, array $categorias, mixed $bd)
{

?>

    <!--solo en index.php, se puede iniciar o cerrar sesión-->
    <form action="" method="post">
        <input type="submit" name="login" value="Iniciar sesión">
        <input type="submit" name="logout" value="Cerrar sesión">
    </form>

    <h1>Tienda</h1>
    <form action="" method="post">
        <div class="filtros">
            <h2>Filtrado de productos</h2>

            <label>Nombre: </label>
            <input type="text" name="nombre" 
            value=<?= $_SESSION['nombreProd'] ?? "" ?>>

            <label>Categoría: </label>
            <select name="categoria">
                <option value="todas">Todas las categorías</option>
                <?php
                $nomCat=$_SESSION['nombreCat'] ?? "";
                foreach ($categorias as $cat) {
                    echo "<option value={$cat['nombre']}".
                    ($nomCat===$cat['nombre'] ? " selected" : "")
                    .">{$cat['nombre']}</option>";
                }
                ?>
            </select>

            <label>Mostrar productos borrados: </label>
            <input type="checkbox" name="borrado" 
            <?= isset($_SESSION["borrado"]) && 
            $_SESSION['borrado'] ? "checked" : "" ?>>

            <input type="submit" name="filtrar" value="Filtrar">
            <input type="submit" name="borrarFiltros" value="Borrar filtros">
        </div>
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
        echo "<input type='submit' name='descargar' 
        value='Descargar datos de productos filtrados'>";
        echo "<input type='submit' name='cargar' 
        value='Cargar fichero de productos'>";
    }
    if ($acceso->puedePermiso(3)) {
        echo "<input type='submit' name='usuarios' value='Usuarios'>";
    }

    echo "</form><div class=\"tarjetas\">";

    foreach ($productos as $prod) {
        // if (!$prod["borrado"]) {

        //     $consulta2 = mysqli_query($bd, "SELECT nombre, borrado from categorias
        //         where nombre ='{$prod["nombre_categoria"]}'");
        //     $categorias = [];
        //     while ($fila = mysqli_fetch_assoc($consulta2)) {
        //         $categorias[] = $fila;
        //     }

        //     foreach ($categorias as $categoria) {
        //         if ($prod["nombre_categoria"] === $categoria["nombre"]) {
        //             if (!$categoria["borrado"])
        //                 mostrarProducto($prod, $acceso);
        //         }
        //     }
        // }

        //if (!$prod["borrado"])
        mostrarProducto($prod, $acceso);
    }

    echo "</div>";
}

function mostrarProducto(array $prod, Acceso $acceso)
{
    echo "<div class='tarjeta'>";

    $fecha = DateTime::createFromFormat('Y-m-d', $prod["fecha_alta"]);
    $fechaDMY = $fecha->format("d/m/Y");

    echo "<img src='imagenes/fotos/productos/{$prod['foto']}' 
                style='width:60px; height:60px;'>" .
        "<h2>{$prod['nombre']} - categoría: {$prod['nombre_categoria']}</h2>" .
        "Fabricante: " . $prod['fabricante'] . "<br>" .
        "Disponibles: " . $prod["unidades"] . "<br>" .
        "Fecha de alta: " . $fechaDMY . "<br>" .
        "Precio: " . number_format($prod["precio_venta"], 2, ',', '.') . "€ <br>".
        ($prod["borrado"] ? "Borrado<br>" : "");

    echo "<select name='selecUds'>";
    $uds = $prod["unidades"];
    for ($i = 1; $i <= $uds; $i++) {
        echo "<option>{$i}</option>";
    }
    echo "</select><button name='comprar' ";
    echo ($acceso->puedePermiso(1) && $uds > 0) ? "" : "disabled=true";
    echo ">Comprar</button>";

    echo "</div>";
}
