<?php

namespace App\Repositories;

interface LoanRepositoryInterface
{
    public function getAll();
    public function find(int $id);
    public function create(mixed $request);
    public function update(mixed $data, $id);
    public function delete(int $id);
}
