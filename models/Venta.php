<?php

class Venta {
    private $pdo;

    public function __construct() {
        $this->pdo = DataBase::Connect();
    }

    public function GetAllVentas(){
        try {
            $sql = "SELECT * FROM ventas";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function GetVentasById($id){
        try {
            $sql = "SELECT * FROM ventas WHERE id = ?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function PostVenta($infoProduct) {
        $datos = array(
            $infoProduct['name'],
            $infoProduct['marca'],
            $infoProduct['price'],
            $infoProduct['cost'],
            $infoProduct['amount']
        );
        try {
            $sql = 'INSERT INTO productos(nombre, marca, precio, costo, cantidad, imagen) VALUES (?,?,?,?,?,?)';
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}