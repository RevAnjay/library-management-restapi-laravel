<?php

namespace App\Services;

use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Repositories\BookRepositoryInterface;

class BookService
{
    public function __construct(private BookRepositoryInterface $bookRepo) {}
    public function addBook(BookRequest $request)
    {
        $validated = $request->validated();
        $book = $this->bookRepo->create($validated);

        return new BookResource($book);
    }

}
