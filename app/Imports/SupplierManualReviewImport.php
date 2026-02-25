<?php

namespace App\Imports;

use App\Models\Layer;
use App\Models\LayerConflict;
use App\Models\Layup;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class SupplierManualReviewImport implements ToCollection, WithHeadingRow
{
    public bool $hasConflict = false;
    protected $supplier_id;
    public function __construct($data)
    {
        $this->supplier_id = $data;
    }

    public function collection(Collection $rows)
    {
        $grouped = $rows->groupBy('layup_name');
        foreach ($grouped as $layupName => $layers) {

            $old_layup = Layup::where([
                'supplier_id' => $this->supplier_id,
                'name'        => $layupName
            ])->with('layers')->first();

            // Jika layup belum ada → insert normal
            if (!$old_layup) {

                $layup = Layup::create([
                    'supplier_id' => $this->supplier_id,
                    'name'        => $layupName,
                    'grade'       => $layers->first()['layup_grade'],
                    'species'     => $layers->first()['species'],
                    'status'      => $layers->first()['status'],
                ]);

                foreach ($layers as $row) {
                    Layer::create([
                        'layup_id'     => $layup->id,
                        'layer_order' => $row['layer_order'],
                        'thickness'   => $row['thickness'],
                        'width'       => $row['width'],
                        'angle'       => $row['angle'],
                        'grade'       => $row['grade'],
                    ]);
                }

                continue;
            }

            // STEP 3 — DETEKSI: apakah ada conflict?
            $hasConflict = false;

            foreach ($layers as $row) {

                $old = $old_layup->layers
                    ->where('layer_order', $row['layer_order'])
                    ->first();

                if (!$old) {
                    $hasConflict = true;
                    break;
                }

                if (
                    (float)$old->thickness !== (float)$row['thickness'] ||
                    (float)$old->width     !== (float)$row['width'] ||
                    (float)$old->angle     !== (float)$row['angle'] ||
                    (string)$old->grade    !== (string)$row['grade']
                ) {
                    $hasConflict = true;
                    break;
                }
            }

            // STEP 4 — JIKA KONFLIK → MASUKKAN SELURUH LAYER
            if ($hasConflict) {

                $this->hasConflict = true;

                foreach ($layers as $row) {
                    LayerConflict::updateOrCreate(
                        [
                            'supplier_id' => $this->supplier_id,
                            'layup_id'    => $old_layup->id,
                            'layer_order' => $row['layer_order'],
                        ],
                        [
                            'thickness' => $row['thickness'],
                            'width'     => $row['width'],
                            'angle'     => $row['angle'],
                            'grade'     => $row['grade'],
                        ]
                    );
                }
            }
        }
    }
}
