<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::query()
            ->with('category')
            ->inCategory($request->integer('category_id') ?: null)
            ->search($request->query('search'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name_ar')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function create(): View
    {
        $this->authorize('create', Book::class);

        $categories = Category::orderBy('name_ar')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        Book::create($data);

        return redirect()
            ->route('admin.books.index')
            ->with('success', __('app.book_created'));
    }


    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        $categories = Category::orderBy('name_ar')->get();

        return view('books.edit', compact('book', 'categories'));
    }


    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('admin.books.index')
            ->with('success', __('app.book_updated'));
    }


    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', __('app.book_deleted'));
    }
}
