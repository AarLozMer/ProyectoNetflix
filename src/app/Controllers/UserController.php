<?php

namespace Ciclost\Proyecto1\Controllers;

use Ciclost\Proyecto1\Interfaces\ControllerInterface;
use Ciclost\Proyecto1\Models\UserModel;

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
        include_once "app/Views/backend/admin.users.index.php";
    }

    public function show(int $id)
    {
        return "Me estas pidiendo los datos del usuario $id";
    }

    public function store()
    {
        return var_dump($_POST);
    }

    public function update(int $id)
    {
        return " {
            'message':'El usuario a editar es' $id
        }";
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
        return "Borrar usuario $id";
    }
}