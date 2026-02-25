<?php

namespace App\Http\Controllers;

use App\Models\Layer;
use Illuminate\Http\Request;

class LayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('layers.index');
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
            'layup_id'     => 'required|integer|exists:layups,id',
            'layer_order' => 'required|integer|min:1',
            'thickness'   => 'required|numeric|min:0',
            'width'       => 'required|numeric|min:0',
            'angle'       => 'required|numeric|between:-90,90',
            'grade'       => 'required|string'
        ]);

        Layer::create([
            'layup_id'     => $request->layup_id,
            'layer_order' => $request->layer_order,
            'thickness'   => $request->thickness,
            'width'       => $request->width,
            'angle'       => $request->angle,
            'grade'       => $request->grade,
        ]);

        return back()->with('success', 'Layer has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
            'layup_id'    => 'required|integer|exists:layups,id',
            'layer_order' => 'required|integer|min:1',
            'thickness'  => 'required|numeric|min:0',
            'width'      => 'required|numeric|min:0',
            'angle'      => 'required|numeric|between:-90,90',
            'grade'       => 'required|string'
        ]);

        $layer = Layer::findOrFail($id);

        $layer->update($request->all());

        return back()->with('success', 'Layer has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $layer = Layer::findOrFail($id);
            $layer->delete();

            return back()->with('success', 'Layer successfully deleted');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete layer');
        }
    }
}
