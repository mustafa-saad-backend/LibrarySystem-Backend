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
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $categories = Category::all();
         return response()->json([
            'message' => __('app.all_categories'),
            'category'=>CategoryResource::collection($categories)
        ], 201);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json([
            'message' => __('app.category_created'),
            'user' => new CategoryResource($category)
        ], 201);
    }

    /**
     * Display the specified resource.
     */

   public function show(int $id)
{
    $category=Category::findOrFail($id);
    return response()->json([
        'message' => __('app.catergory_show'),
        'category'=>new CategoryResource($category)
        ], 200);

}

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());
        return response()->json([
       'message' => __('app.category_updated'),
        'category'=>new CategoryResource($category)
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json([
       'message' => __('app.category_deleted')], 200);

}
}
