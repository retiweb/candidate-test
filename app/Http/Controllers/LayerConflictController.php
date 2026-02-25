<?php

namespace App\Http\Controllers;

use App\Models\Layer;
use App\Models\LayerConflict;
use App\Models\Layup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LayerConflictController extends Controller
{
    //

    public function index($supplier_id)
    {
        $layups = Layup::where('supplier_id', $supplier_id)
            ->whereHas('layer_conflicts')
            ->with([
                'layers' => fn($q) => $q->orderBy('layer_order'),
                'layer_conflicts' => fn($q) => $q->orderBy('layer_order')
            ])
            ->get()
            ->map(function ($layup) {

                $conflicts = $layup->layer_conflicts->keyBy('layer_order');

                // Tandai existing layers
                $layup->layers = $layup->layers->map(function ($layer) use ($conflicts) {

                    $incoming = $conflicts[$layer->layer_order] ?? null;

                    $layer->is_conflict = $incoming && (
                        $layer->thickness != $incoming->thickness ||
                        $layer->width     != $incoming->width ||
                        $layer->angle     != $incoming->angle ||
                        $layer->grade     != $incoming->grade
                    );

                    return $layer;
                });

                // Tandai incoming layers
                $layup->layer_conflicts = $layup->layer_conflicts->map(function ($incoming) use ($layup) {

                    $existing = $layup->layers->firstWhere('layer_order', $incoming->layer_order);

                    $incoming->is_conflict = $existing && (
                        $existing->thickness != $incoming->thickness ||
                        $existing->width     != $incoming->width ||
                        $existing->angle     != $incoming->angle ||
                        $existing->grade     != $incoming->grade
                    );

                    return $incoming;
                });

                return $layup;
            });

        return view('layer_conflict.index', compact('layups'));
    }

    public function resolve(Request $request, $layup_id)
    {
        DB::transaction(function () use ($request, $layup_id) {

            if ($request->action === 'accept') {

                Layer::where('layup_id', $layup_id)->delete();

                $conflicts = LayerConflict::where('layup_id', $layup_id)->get();

                foreach ($conflicts as $c) {
                    Layer::create([
                        'layup_id' => $layup_id,
                        'layer_order' => $c->layer_order,
                        'thickness' => $c->thickness,
                        'width' => $c->width,
                        'angle' => $c->angle,
                        'grade' => $c->grade,
                    ]);
                }
            }

            LayerConflict::where('layup_id', $layup_id)->delete();
        });

        return response()->json(['success' => true]);
    }
}
