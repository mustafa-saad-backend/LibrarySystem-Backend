<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FavoriteRequest;
use App\Http\Requests\Api\StoreFavoriteRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * عرض قائمة الكتب المفضلة باستخدام BookResource مباشرة
     */
    public function index(Request $request)
    {
        $favoriteBooks = Book::with('category')
            ->whereHas('favoritedBy', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => __('app.favorites'),
            'data' => BookResource::collection($favoriteBooks),
        ], 200);
    }

    /**
     * إضافة أو إزالة الكتاب من المفضلة (Toggle)
     */
    public function store(StoreFavoriteRequest $request)
    {
        $userId = $request->user()->id;
        $bookId = $request->validated()['book_id'];

        $favorite = Favorite::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json([
                'message' => __('app.favorite_removed'),
                'is_favorite' => false,
            ], 200);
        }

        Favorite::create([
            'user_id' => $userId,
            'book_id' => $bookId,
        ]);

        return response()->json([
            'message' => __('app.favorite_added'),
            'is_favorite' => true,
        ], 201);
    }
}
