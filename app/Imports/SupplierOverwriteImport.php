<?php

namespace App\Imports;

use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class SupplierOverwriteImport implements ToCollection, WithHeadingRow
{
    protected $supplier_id;
    public function __construct($data)
    {
        $this->supplier_id = $data;
    }

    public function collection(Collection $rows)
    {
        $grouped = $rows->groupBy('layup_name');

        foreach ($grouped as $layupName => $items) {

            DB::transaction(function () use ($layupName, $items) {

                $oldLayup = Layup::where([
                    'supplier_id' => $this->supplier_id,
                    'name' => $layupName,
                ])->first();

                if ($oldLayup) {
                    Layer::where('layup_id', $oldLayup->id)->delete();
                    $oldLayup->delete();
                }

                $first = $items->first();

                $layup = Layup::create([
                    'supplier_id' => $this->supplier_id,
                    'name'        => $layupName,
                    'grade'       => $first['layup_grade'],
                    'species'     => $first['species'],
                    'status'      => $first['status'],
                ]);

                foreach ($items as $row) {
                    Layer::create([
                        'layup_id'     => $layup->id,
                        'layer_order' => $row['layer_order'],
                        'thickness'   => $row['thickness'],
                        'width'       => $row['width'],
                        'angle'       => $row['angle'],
                        'grade'       => $row['grade'],
                    ]);
                }
            });
        }
    }
}
