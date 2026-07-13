<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
 
    public function index()
    {
        $categories = Category::latest()->paginate(5);
        return view('Categories.index', compact('categories'));
    }

   public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        
        Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

       
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

  
    public function show(Category $category)
    {
      return view('categories.show', compact('category'));
    }

   
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

  
    public function update(Request $request, Category $category)
    {
    
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

       
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

   
   public function destroy(Category $category)
    {
       
        if ($category->productRelations()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori gagal dihapus karena masih memiliki produk di dalamnya!');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
