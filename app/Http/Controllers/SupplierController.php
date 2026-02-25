<?php

namespace App\Http\Controllers;

use App\Models\LayerConflict;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $suppliers = Supplier::withCount('layups')->get()->toArray();

        return view('suppliers.index', compact('suppliers'));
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

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|string',
            'location' => 'required|string',
            'certificate' => 'required|string'
        ]);

        Supplier::create([
            'name' => $request->name,
            'email' => $request->email,
            'location' => $request->location,
            'certificate' => $request->certificate
        ]);

        return back()->with('success', 'Supplier successfully created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $supplier = Supplier::with('layups.layers')->find($id);
        $conflictLayups = LayerConflict::select('layup_id')
            ->distinct()
            ->pluck('layup_id');
        $conflict_count = sizeof($conflictLayups);

        return view('suppliers.detail', compact('supplier', 'conflict_count'));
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
            'email' => 'required|email|string',
            'location' => 'required|string',
            'certificate' => 'required|string'
        ]);


        $supplier = Supplier::find($id);

        $supplier->update($request->all());

        return back()->with('success', 'Supplier successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return back()->with('success', 'Supplier successfully deleted');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete supplier');
        }
    }

    public function search_name(Request $request)
    {
        $suppliers = Supplier::withCount('layups')->where('name', 'like', "%$request->name%")->get();

        return $suppliers;
    }
}
