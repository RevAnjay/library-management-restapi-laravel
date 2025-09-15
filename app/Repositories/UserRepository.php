<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function find(int $id)
    {
        return User::find($id);
    }
    public function create(mixed $data)
    {
        return User::create($data);
    }
    public function update(mixed $data, int $id)
    {
        
    }
    public function delete(int $id)
    {

    }
}
