<?php

namespace App\Http\Controllers;

use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Http\Request;

class LayupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('layups.index');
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
            'supplier_id' => 'required|numeric',
            'name' => 'required|string|max:255',
            'species' => 'required|string',
            'grade' => 'required|string',
            'status' => 'required|string',
        ]);

        Layup::create($request->all());

        return back()->with('success', 'Supplier layup successfully created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $layup = Layup::with('supplier', 'layers')->findOrFail($id);
        return view('layups.detail', compact('layup'));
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

    public function check_name(Request $request)
    {
        $exists = Layup::where('name', $request->name)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    public function create_duplicate($layup_id)
    {
        $layup = Layup::with('layers')->findOrFail($layup_id);

        // hitung jumlah duplicate yang sudah ada
        $count = Layup::where('name', 'like', $layup->name . ' duplicate%')->count();

        $newName = $layup->name . ' duplicate ' . ($count + 1);

        // clone layup
        $newLayup = Layup::create([
            'name' => $newName,
            // copy kolom lain kecuali id, created_at, updated_at
            ...$layup->only([
                'supplier_id',
                'species',
                'grade',
                'status',
                // tambahkan field lain sesuai tabel
            ])
        ]);

        // clone layers
        foreach ($layup->layers as $layer) {
            Layer::create([
                ...$layer->only([
                    'layer_order',
                    'thickness',
                    'width',
                    'angle',
                    'grade',
                    // field lain sesuai tabel
                ]),
                'layup_id' => $newLayup->id,
            ]);
        }

        return back()->with('success', 'Layup duplicate created: ' . $newName);
    }
}
