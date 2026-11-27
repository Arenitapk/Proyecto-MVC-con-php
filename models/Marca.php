<?php

class Marca {
    private $pdo;

    public function __construct() {
        $this->pdo = DataBase::Connect();
    }

    public function GetAllMarcas() {
        try {
            $sql = 'SELECT * FROM marcas';
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function GetMarcaByID($id) {
        try {
            $sql = 'SELECT * FROM marcas WHERE id = ?';
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function PostMarcas($infoMarca) {
        $data = array(
            $infoMarca['nombre'],
            $infoMarca['descripcion']
        );
        try {
            $sql = 'INSERT INTO marcas(nombre, descripcion) VALUES (?,?)';
            return $this->pdo->prepare($sql)->execute($data);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function UpdateMarcas($infoMarca) {
        $data = array(
            $infoMarca['nombre'],
            $infoMarca['descripcion'],
            $infoMarca['id']
        );
        try {
            $sql = 'UPDATE marcas SET nombre = ?, descripcion = ? WHERE id = ?';
            return $this->pdo->prepare($sql)->execute($data);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
    public function DeleteMarca($id) {
        try {
            $sql = 'DELETE FROM marcas WHERE id = ?';
            $this->pdo->prepare($sql)->execute(array($id));
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}