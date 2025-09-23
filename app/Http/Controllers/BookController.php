<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Repositories\BookRepositoryInterface;
use App\Services\BookService;
use DB;

class BookController extends Controller
{
    public function __construct(private BookService $bookService, private BookRepositoryInterface $bookRepo) {}

    public function getAllBook()
    {
        try {
            $book = $this->bookRepo->getAll();
            return ResponseHelper::success(BookResource::collection($book), 'berhasil mengambil semua data buku');
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }

    public function getBook($slug)
    {
        try {
            $book = $this->bookRepo->find($slug);
            return ResponseHelper::success(new BookResource($book), 'berhasil mengambil data buku');
        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }

    public function addBook(BookRequest $request)
    {
        DB::beginTransaction();
        try {
            $book = $this->bookService->addBook($request);

            DB::commit();
            return ResponseHelper::success($book, 'berhasil menambahkan buku baru.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(null, $th->getMessage());
        }
    }


    public function editBook(BookRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $book = $this->bookRepo->update($request, $id);

            DB::commit();
            return ResponseHelper::success($book, 'berhasil mengubah data buku');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(null, $th->getMessage());
        }
    }

    public function deleteBook($id)
    {
        DB::beginTransaction();
        try {
            $this->bookRepo->delete($id);

            DB::commit();
            return ResponseHelper::success(null, 'berhasil menghapus buku');
        } catch(\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(null, $th->getMessage());
        }
    }
}
