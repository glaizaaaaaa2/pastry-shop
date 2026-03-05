<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\IdGenerator;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'is_active' => ['nullable','boolean'],
        ]);

        $c = new Category();
        $c->id = IdGenerator::prefixed('categories', 'CAT', 4);
        $c->name = $data['name'];
        $c->is_active = $request->boolean('is_active', true);
        $c->save();

        return redirect()->route('admin.categories.index')->with('toast', 'Category created.');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'is_active' => ['nullable','boolean'],
        ]);

        $category->name = $data['name'];
        $category->is_active = $request->boolean('is_active', true);
        $category->save();

        return redirect()->route('admin.categories.index')->with('toast', 'Category updated.');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('toast', 'Category deleted.');
    }
}
