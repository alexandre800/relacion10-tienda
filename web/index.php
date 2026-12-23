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

$consulta=mysqli_query($bd, "SELECT * from cons_productos");
$productos=[];
while($fila = mysqli_fetch_assoc($consulta)){
    $productos[]=$fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relación 10", $barra);
cuerpo($acceso, $productos); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera()
{
}

//vista
function cuerpo(Acceso $acceso, array $productos)
{

?>

    <!--solo en index.php, se puede iniciar o cerrar sesión-->
    <form action="" method="post">
        <input type="submit" name="login" value="Iniciar sesión">
        <input type="submit" name="logout" value="Cerrar sesión">
    </form>

    <h1>Tienda</h1>
<?php

if($acceso->hayUsuario()){
    echo "<button>Mi perfil</button>";
}
if($acceso->puedePermiso(1)){
    echo "<button>Mis compras</button>";
    echo "<button>Cesta de la compra</button>";
}
if($acceso->puedePermiso(2)){
    echo "<button>Productos</button>";
    echo "<button>Categorías</button>";
}
if($acceso->puedePermiso(3)){
    echo "<button>Usuarios</button>";
}

echo "<div class=\"tarjetas\">";

foreach($productos as $prod){
    echo "<div class='tarjeta'>";

    $fecha = DateTime::createFromFormat('Y-m-d', $prod["fecha_alta"]);
    $fechaDMY = $fecha->format("d/m/Y");

    echo "<img src='/imagenes/fotos/{$prod['foto']}' alt='sin imagen'>".
    "<h2>{$prod['nombre']} - categoría: {$prod['nombre_categoria']}</h2>".
    "Fabricante: ".$prod['fabricante']."<br>".
    "Disponibles: ".$prod["unidades"]."<br>".
    "Fecha de alta: ".$fechaDMY."<br>".
    "Precio: ".$prod["precio_venta"]."€ <br>";

    echo "<select name='selecUds'>";
    $uds = $prod["unidades"];
    for($i=1; $i<=$uds; $i++){
        echo "<option>{$i}</option>";
    }
    echo "</select><button name='comprar' ";
    echo ($acceso->puedePermiso(1)) ? "" : "disabled=true";
    echo ">Comprar</button>";

    echo "</div>";
}

echo "</div>";

}
