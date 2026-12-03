<?php

require_once("models/Venta.php");
require_once("models/Producto.php");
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
        $productos = new Producto();
        $productos = $productos->GetProductsSales();
        $ventas = $this->modelo->GetAllVentas();
        require "views/template/header.php";
        require "views/ventas/formventa.php";
        require "views/template/footer.php";
    }
    public function RegistrarVenta(){
        header("Content-Type : application/json");

        $data = json_decode(file_get_contents("php://input"), true);
        $productos = $data["productos"] ?? [];
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            echo json_encode(['ok'=>false, 'message'=>'Peticion invalida']);
            exit;
        }
        try {
            $id = (new Venta())->Registrar($productos);
            echo json_encode((['ok'=>true, 'idVenta'=>$id]));
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode(['ok'=>false, 'message'=>'Error al registrar venta']);
        }
        }
}