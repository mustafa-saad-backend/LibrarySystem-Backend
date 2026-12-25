<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{

    public function index(Request $request)
    {
        $books = Book::query()
            ->with('category')
            ->inCategory($request->integer('category_id') ?: null)
            ->search($request->input('search'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'message' => __('app.books'),
            'data' => BookResource::collection($books)
        ], 200);

        // $book=Book::all();
        //  return response()->json([
        //     'message' => __('app.books'),
        //     'book'=>BookResource::collection($book)
        // ], 201);
    }


    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book = Book::create($data);

        return response()->json([
            'message' => __('app.book_created'),
            'data' => new BookResource($book->fresh()->load(('category')))
        ], 201);


    }


    public function show(Book $book)
    {
        return new BookResource($book->load('category'));


    }


    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }

            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return response()->json([
            'message' => __('app.book_updated'),
            'data' => new BookResource($book)
        ], 201);


       
    }


    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }
        $book->delete();

        return response()->json([
            'message' => __('app.book_deleted')
        ]);
    }
}
