<?php

namespace Ciclost\Proyecto1\Models;

use Ciclost\Proyecto1\Class\User;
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
        $resultado=$stmt->fetchAll(PDO::FETCH_ASSOC);

        /*
         * Ejemplos de salida de un usuario
            echo "El nombre del usuario es: ".$resultado[0]['name'];
            echo "\nEl telefono del usuario es:".$resultado[0]['phone'];
        */
        return User::createMultipleUsersFromArray($resultado);
    }


}