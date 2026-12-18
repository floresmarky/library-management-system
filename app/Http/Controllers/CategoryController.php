<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index() { $categories = Category::withCount('books')->orderBy('name')->paginate(12); return view('categories.index', compact('categories')); }
    public function show(Category $category)
    {
        $books = $category->books()->with('category')->orderBy('title')->paginate(12);
        return view('categories.show', compact('category', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:categories,name']]);
        Category::create($data);
        return back()->with('success', 'Category created.');
    }
    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)]]);
        $category->update($data);
        return back()->with('success', 'Category updated.');
    }
    public function destroy(Category $category)
    {
        if ($category->books()->exists()) return back()->with('error', 'Move or reassign this category’s books before deleting it.');
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
