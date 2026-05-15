<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SuplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $suppliers = Supplier::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%$search%");
        })->get();

        return view('suplier', compact('suppliers'));
    }

    public function create()
    {
        return view('suplier.create');
    }

    public function store(Request $request)
    {
        Supplier::create($request->all());
        return redirect('/supplier')->with('success', 'Supplier berhasil ditambah');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect('/supplier')->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy($id)
    {
        Supplier::destroy($id);
        return redirect('/supplier')->with('success', 'Supplier berhasil dihapus');
    }
}