<?php

namespace Ciclost\Proyecto1\Models;

use PDO;
use PDOException;
class UserModel
{
    public static function getUsers():array {
        $conexion="";

        try {
            $conexion = new PDO("mysql:host=mariadb;dbname=netflix",
                "aaron",
                "1234",);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        $sql = "SELECT * FROM users";
        $stmt = $conexion->prepare($sql);

        $stmt->execute();
        $resultado=$stmt->fetchAll();

        var_dump($resultado);

        return [];
    }


}