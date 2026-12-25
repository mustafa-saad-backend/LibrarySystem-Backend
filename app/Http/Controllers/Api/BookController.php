<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            $books = Book::query()
            ->with('category')
            ->inCategory($request->integer('category_id') ?: null)
            ->search($request->input('search'))
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return response()->json([
            'message' => __('app.books'),
            'data' => BookResource::collection($books)
        ], 200);

    }



    public function show(Book $book)
    {
        return new BookResource($book->load('category'));
    }

}
