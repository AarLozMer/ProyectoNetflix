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
    public function store();

    // Modificar usuario
    public function update(int $id);

    public function edit(int $id);

    // Borrar Usuario
    public function destroy(int $id);

}