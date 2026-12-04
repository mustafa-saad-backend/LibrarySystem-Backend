<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book=Book::all();
         return response()->json([
            'message' => __('app.books'),
            'book'=>BookResource::collection($book)
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {

        $book = Book::create($request->validated());
        return response()->json([
            'message' => __('app.book_created'),
            'book' => new BookResource($book)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    $book=Book::findOrFail($id);
    if(!$book->quantity>0){
        return response()->json([
        'message' => __('app.not_available'),
        'book'=>new BookResource($book)
        ], 404);
    }
        return response()->json([
        'message' => __('app.available'),
        'book'=>new BookResource($book)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, string $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->validated());
        return response()->json([
       'message' => __('app.book_updated'),
        'Book'=>new BookResource($book)
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return response()->json([
            'message' => __('app.book_deleted'),
            'book'=>new BookResource($book)
        ], 200);
    }
}
