<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
  
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(5);
        return view('Suppliers.index', compact('suppliers'));
    }

   

    public function create()
    {

         return view('suppliers.create');
         
         
    }


    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'phone' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Supplier::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Supplier berhasil ditambahkan!');
    }

   
    public function show(Supplier $supplier)
    {
         return view('suppliers.show', compact('supplier'));
    }

   
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

  
    public function update(Request $request, Supplier $supplier)
    {
          $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $supplier->id,
            'phone' => 'required|string|max:255|',
            'description' => 'nullable|string',
        ]);

        $supplier->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Supplier berhasil diperbarui!');
    
    }

    public function destroy(Supplier $supplier)
    {
      
        if ($supplier->productRelations()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier gagal dihapus karena masih memiliki produk di dalamnya!');
        }

        $supplier->delete();

        return redirect()->route('categories.index')
            ->with('success', 'supplier berhasil dihapus!');
    }
}
