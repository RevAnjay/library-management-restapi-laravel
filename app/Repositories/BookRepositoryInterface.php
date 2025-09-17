<?php

namespace App\Repositories;

interface BookRepositoryInterface
{
    public function getAll();
    public function find(string $slug);
    public function create(mixed $request);
    public function update(mixed $data, $id);
    public function delete(int $id);
}
