<?php

class Producto {
    private $pdo;
    public function __construct() {
        $this->pdo = DataBase::Connect();
    }

    public function Cantidad() {
        try {
            $sql = "SELECT SUM(cantidad) as cantidad from productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Total() {
        try {
            $sql = "SELECT SUM(cantidad * precio) as total_productos from productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function MaxProduct() {
        try {
            $sql = "SELECT precio FROM productos WHERE precio = (SELECT MAX(precio) FROM productos)";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function GetProducts() {
        try {
            $sql = "SELECT * FROM productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function GetProductsSales() {
        try {
            $sql = "SELECT p.id, p.nombre, m.nombre as marca, p.precio, p.cantidad FROM productos p JOIN marcas m ON p.marca = m.id";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function GetProductById($id) {
        try {
            $sql = "SELECT * FROM productos WHERE id = ?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function PostProducts($infoProduct, $imagen) {
        $datos = array(
            $infoProduct['name'],
            $infoProduct['marca'],
            $infoProduct['price'],
            $infoProduct['cost'],
            $infoProduct['amount'],
            $imagen
        );
        try {
            $sql = 'INSERT INTO productos(nombre, marca, precio, costo, cantidad, imagen) VALUES (?,?,?,?,?,?)';
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

        public function UpdateProduct($infoProduct, $imagen) {
        $datos = array(
            $infoProduct['name'],
            $infoProduct['marca'],
            $infoProduct['price'],
            $infoProduct['cost'],
            $infoProduct['amount'],
            $imagen,
            $infoProduct['id']
        );
        try {
            $sql = 'UPDATE productos SET nombre = ?, marca = ?, precio = ?, costo = ?, cantidad = ?, imagen = ? WHERE id = ?';
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function Delete($id) {
        try {
            $sql = 'DELETE FROM productos WHERE id = ?';
            $this->pdo->prepare($sql)->execute(array($id));
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}