<?php

require_once("models/Venta.php");
class ventaController {
    public $modelo;

    public function __construct() {
        $this->modelo = new Venta();
    }
    public function showallsells() {
        $ventas = $this->modelo->GetAllVentas();
        require "views/template/header.php";
        require "views/ventas/allventas.php";
        require "views/template/footer.php";
    }
    public function formventa(){
        $ventas = $this->modelo->GetAllVentas();
        require "views/template/header.php";
        require "views/ventas/formventa.php";
        require "views/template/footer.php";
    }
}