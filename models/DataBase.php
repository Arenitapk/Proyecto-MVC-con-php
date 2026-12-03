<?php

class DataBase {
    const servidor = "localhost";
    const userDB = "postgres";
    const password = "1234";
    const nameDB = "tiendaproductos";

    public static function Connect() {
        try {
            $connection = new PDO("pgsql:host=".self::servidor.";port=5432;dbname=".self::nameDB.";user=".self::userDB.";password=".self::password);
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $connection;
        } catch (PDOException $e) {
            die( "It's throwing an error".$e->getMessage());
        }
    }
}