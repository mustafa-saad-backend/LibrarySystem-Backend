<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::withCount('books')
            ->paginate(15);

        return response()->json([
            'message' => __('app.all_categories'),
            'category' => CategoryResource::collection($categories)
        ], 201);


        // $categories = Category::all();
        //      return response()->json([
        //         'message' => __('app.all_categories'),
        //         'category'=>CategoryResource::collection($categories)
        //     ], 201);
    }


    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json([
            'message' => __('app.category_created'),
            'user' => new CategoryResource($category)
        ], 201);
    }


    public function show(Category $category)
    {

        return response()->json([
            'message' => __('app.catergory_show'),
            'category' => new CategoryResource($category->loadCount('books')->load('books'))
        ], 200);
    }


    public function update(UpdateCategoryRequest $request, Category $category)
    {

        $category->update($request->validated());
        return response()->json([
            'message' => __('app.category_updated'),
            'category' => new CategoryResource($category)
        ], 200);
    }



    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        if (!$category->canBeDelete()) {
            return response()->json([
                'message' => __('app.category_has_books')
            ], 422);
        }

        $category->delete();
        return response()->json([
            'message' => __('app.category_deleted')
        ], 200);
    }
}
