<?php

namespace App\Http\Controllers;

use App\Models\Layup;
use Illuminate\Http\Request;

class SupplierLayupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $supplier_layup = Layup::with('layers')->findOrFail($id);

        return view('suppliers.layups.detail', compact('supplier_layup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string',
            'grade' => 'required|string',
            'status' => 'required|string',
        ]);

        $supplier_layup = Layup::findOrFail($id);

        $supplier_layup->update($request->all());

        return back()->with('success', 'Supplier layup successfully updated');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $layup = Layup::findOrFail($id);
            $layup->delete();

            return back()->with('success', 'Supplier Layup successfully deleted');
        } catch (\Exception $e) {
        return back()->with('error', 'Failed to delete layup');
        }
    }
}
