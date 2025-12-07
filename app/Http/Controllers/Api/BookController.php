<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('published_date', 'desc')->get();

        return response()->json($books);
    }

    public function featured()
    {
        $books = Book::orderBy('published_date', 'desc')->limit(2)->get();

        return response()->json($books);
    }
}
