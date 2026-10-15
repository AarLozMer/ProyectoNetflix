<?php

namespace Ciclost\Proyecto1\Controllers;

use Ciclost\Proyecto1\Interfaces\ControllerInterface;

class UserController implements ControllerInterface
{

    public function index()
    {
        return "Pagina para ver todos los usuarios";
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