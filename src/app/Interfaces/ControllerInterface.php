<?php

namespace Ciclost\Proyecto1\Interfaces;

interface ControllerInterface
{
    // Ver todos los usuarios
    public function index();

    // Ver un solo usuario
    public function show(int $id);

    // Crear usuario
    public function create();

    // Modificar usuario
    public function update(int $id);

    // Borrar Usuario
    public function delete(int $id);

}