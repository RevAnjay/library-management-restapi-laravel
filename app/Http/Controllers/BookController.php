<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function addBook()
    {
        try {

        } catch (\Throwable $th) {
            return ResponseHelper::error(null, $th->getMessage());
        }
    }
}
