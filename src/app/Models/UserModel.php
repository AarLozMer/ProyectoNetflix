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
    public static function saveUser(User $user):bool {
        $conexion="";
        try  {
            $conexion= new PDO("mysql:host=mariadb; dbname=netflix",
                "aaron", "1234");
            $conexion->setAttribute(PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        $sql="INSERT INTO users (name, address, phone, birthdate, password, email) 
              VALUES (:nombre, :direccion, :telefono, STR_TO_DATE(:fechanac, '%Y-%m-%d'), :contrasenya, :correo)";
        $stmt=$conexion->prepare($sql);
        $stmt->bindValue("nombre", $user->getName());
        $stmt->bindValue("direccion", $user->getAddress());
        $stmt->bindValue("telefono", $user->getPhone());
        $stmt->bindValue("fechanac", $user->getBirthdate()->format('Y-m-d'));
        $stmt->bindValue("contrasenya", $user->getPassword());
        $stmt->bindValue("correo", $user->getEmail());

        $stmt->execute();

        $resultado=$stmt->rowCount();
        var_dump($resultado);
        if (!$resultado) {
            return false;
        } else {
            return true;
        }
    }

    public static function deleteUser(int $idUser):bool{
        $conexion="";
        try {
            $dsn= "mysql:host=mariadb;dbname="
                .$_ENV['MARIADB_DBNAME'];
            $usuarioBD=$_ENV['MARIADB_USER'];
            $passwordBD=$_ENV['MARIADB_PASSWORD'];
            $conexion = new PDO($dsn, $usuarioBD, $passwordBD);

            $conexion->setAttribute(PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo $e->getMessage();
        }

        $sql="DELETE FROM users WHERE id=?";
        $stmt = $conexion->prepare($sql);

        $stmt->bindValue(1, $idUser);

        $stmt->execute();

        if ($stmt->rowCount()) {
            return true;
        } else {
            return false;
        }
    }
    public static function getUserById(int $idUser):User {
      $conexion = "";
      try {
          $conexion = new PDO("mysql:host=mariadb;dbname=netflix", "aaron", "1234");
          $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      } catch(PDOException $e) {
          echo $e->getMessage();
      }
      $sql="SELECT * FROM users where id=:id";
      $stmt = $conexion->prepare($sql);

      $stmt->bindValue("id", $idUser);
      $stmt->execute();

      $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if($resultado) {
            return User::createFromArray($resultado);
        } else {
            return false;
        }

    }

    public static function updateUser(User $user):bool {
        $conexion="";
        try  {
            $conexion= new PDO("mysql:host=mariadb; dbname=netflix",
                "aaron", "1234");
            $conexion->setAttribute(PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        $sql="UPDATE users SET address=:direccion, birthdate=STR_TO_DATE(:fechanac, '%Y-%m-%d'),
                 email=:correo, 
                 password=:contrasenya,
                 phone=:telefono,
                 name=:nombre WHERE id=:id";
        $stmt=$conexion->prepare($sql);
        $stmt->bindValue("nombre", $user->getName());
        $stmt->bindValue("direccion", $user->getAddress());
        $stmt->bindValue("telefono", $user->getPhone());
        $stmt->bindValue("fechanac", $user->getBirthdate()->format('Y-m-d'));
        $stmt->bindValue("contrasenya", $user->getPassword());
        $stmt->bindValue("correo", $user->getEmail());
        $stmt->bindValue("id", $user->getId());

        $stmt->execute();

        $resultado=$stmt->rowCount();
        var_dump($resultado);
        if (!$resultado) {
            return false;
        } else {
            return true;
        }
    }

}