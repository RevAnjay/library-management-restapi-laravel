<?php

namespace App\Repositories;

use App\Models\Book;

class BookRepository implements BookRepositoryInterface
{
    public function getAll()
    {
        return Book::all();
    }
    public function find(string $slug)
    {
        return Book::where('slug', $slug)->first();
    }
    public function create(mixed $data)
    {
        return Book::create($data);
    }
    public function update(mixed $data, $id)
    {
        $loan = Book::find($id);
        return $loan->update($data);
    }
    public function delete(int $id)
    {
        return Book::destroy($id);
    }
}
