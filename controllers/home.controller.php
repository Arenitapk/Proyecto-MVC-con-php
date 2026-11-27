<?php
require "models/Producto.php";
class HomeController {
    function Home() {
        $producto = new Producto();
        $resultado = $producto->Cantidad()->cantidad;
        $resultado_total = $producto->Total()->total_productos;
        $resultado_promedio = $producto->MaxProduct()->precio;

        require "views/template/header.php";
        require "views/home.php";
        require "views/template/footer.php";
    }
}
