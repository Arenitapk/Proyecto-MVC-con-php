<?php

class DataBase {
    const servidor = "localhost";
    const userDB = "postgres";
    const password = "1234";
    const nameDB = "tiendaproductos";

    public static function Connect() {
        try {
            $conecction = new PDO("pgsql:host=".self::servidor.";port=5432;dbname=".self::nameDB.";user=".self::userDB.";password=".self::password);
            $conecction->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conecction;
        } catch (PDOException $e) {
            return "It's throwing an error".$e->getMessage();
        }
    }
}