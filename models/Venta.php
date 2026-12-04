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
    public function Registrar(array $productos){
        $this->pdo->beginTransaction();
        try {
            $this->pdo->exec('INSERT INTO ventas (fecha, usuario_id, cliente_id, valor_total) VALUES (NOW(), 1, 1, 1)');
            $idVenta = (int) $this->pdo->lastInsertId();
            $total = 0;
            $consultaPrecioCosto = $this->pdo->prepare('SELECT precio, costo FROM productos WHERE id=?');
            $consultaDetalle = $this->pdo->prepare('INSERT INTO ventas_productos (ventas_id, productos_id, costo, precio, cantidad) VALUES (?,?,?,?,?)');
            error_log(print_r($productos, true));
            foreach($productos as $p){
                $id = (int) ($p['id'] ?? 0);
                $cantidad = (int) ($p['cantidad'] ?? 0);
                if ($id <= 0 || $cantidad <= 0) throw new Exception('Error en el id o la cantidad del producto');
                $consultaPrecioCosto->execute([$id]);
                $precioCosto = $consultaPrecioCosto->fetch(PDO::FETCH_OBJ);
                $consultaDetalle->execute([$idVenta, $id, $precioCosto->costo, $precioCosto->precio, $cantidad]);
                $total += $precioCosto->precio * $cantidad;
            }
            $this->pdo->prepare('UPDATE ventas SET valor_total = ? WHERE id = ?')->execute([$total, $idVenta]);
            $this->pdo->commit();
            return $idVenta;
        } catch (\Throwable $e) {
            error_log('Kevin'.$e->getMessage());
            $this->pdo->rollBack();
    }
        
}
}