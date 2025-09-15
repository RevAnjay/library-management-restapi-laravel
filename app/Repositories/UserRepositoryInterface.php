<?php

namespace App\Repositories;

interface UserRepositoryInterface
{
    public function find(int $id);
    public function create(mixed $data);
    public function update(mixed $data, int $id);
    public function delete(int $id);
}
