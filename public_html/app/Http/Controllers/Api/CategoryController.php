<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Kan-jibou l-Categories + Sh7al mn produit fihom
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return response()->json($categories);
    }

    // 2. L'Ajout (Create)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = new Category();
        $category->name = $data['name'];
        $category->save();
        
        $category->products_count = 0; 

        return response()->json($category, 201);
    }

    // 3. L'Modification (Update)
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->name = $data['name'];
        $category->save();
        
        $category->loadCount('products'); 

        return response()->json($category);
    }

    // 4. L-Mssee7 (Delete)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully']);
    }
}