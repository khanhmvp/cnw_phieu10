<?php
namespace App\Http\Controllers\Lab;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryLabController extends Controller{
    public function index()
    {
        return response()->json(Category::all(),200);
    }
    public function categoryWithProducts()
    {
        return response()->json(Category::with('products')->get(), 200);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
    public function show($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        return response()->json($category, 200);
    }
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'description' => 'nullable|string',
        ]);
        $category->update($validated);
        return response()->json($category, 200);
    }
    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        if ($category->products()->count() > 0) {
            return response()->json(['message' => 'Cannot delete category with associated products'], 422);
        }
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully'], 200);
    }
}