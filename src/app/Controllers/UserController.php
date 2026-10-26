<?php

namespace Ciclost\Proyecto1\Controllers;

use Ciclost\Proyecto1\Class\User;
use Ciclost\Proyecto1\Interfaces\ControllerInterface;
use Ciclost\Proyecto1\Models\UserModel;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class UserController implements ControllerInterface
{

    public function index()
    {
        /* Necesitamos preguntarle al modelo y que me de un array con
           Los objetos que representen todos los usuarios que hay en la BD
        */

        $usuarios=UserModel::getUsers();
        var_dump($usuarios);

        // Tengo que crear una vista donde se muestre una tabla con todos los usuarios

        include_once "./app/Views/backend/admin.users.index.php";
    }

    public function show(int $id)
    {
        return "Me estas pidiendo los datos del usuario $id";
    }

    public function store()
    {

        // Validar los datos que me han llegado
        $validacion= User::validateUserCreation($_POST);

        if ($validacion===true) {
            // El usuario ha sido validado correctamente
            $usuario = User::createFromArray($_POST);

            // Enviar al modelo la instancia del objeto que debe guardar en la BD
            if (!UserModel::saveUser($usuario)){
                return "Ha ocurrido un error de almacenamiento";
            } else {
                return "Se ha guardado";
            }
        } else {
            // Ha habido errores de validacion
            foreach ($validacion as $error) {
                echo $error;
            }
        }
    }

    public function update(int $id)
    {
        $datosAModificar=json_decode(
            file_get_contents("php://input"),
            true
        );

        $datosAModificar['id']=$id;
        $validacion = User::validateUserUpdate($datosAModificar);

        // Leer un usuario de la base de datos
        $usuarioAntiguo = UserModel::getUserById($id);

        if($usuarioAntiguo===false) {
            return "No se ha encontrado el usuario a modificar";
        } else {
            $usuarioNuevo = User::updateFromArray($usuarioAntiguo, $datosAModificar);

            if (UserModel::updateUser($usuarioNuevo)) {
                return "Usuario modificado correctamente";
            } else {
                return "Error al modificar el usuario";
            }
        }
    }

    public function create()
    {
        // TODO: Implement create() method.
    }

    public function edit(int $id)
    {
        // TODO: Implement edit() method.
    }

    public function destroy(int $id)
    {
        if (UserModel::deleteUser($id)) {
            // Si se ha borrado correctamente
            http_response_code(200);
            header('Content-Type: application/json');
            return json_encode([
                "error"=>false,
                "message"=>"Usuario eliminado correctamente",
                "code"=>200
            ]);
        } else {
           // Si ha ocurrido algún fallo
            http_response_code(404);
            header('Content-Type: application/json');
            return json_encode([
                "error"=>true,
                "message"=>"No se ha podido eliminar el usuario",
                "code"=>404
            ]);
        }
    }
}