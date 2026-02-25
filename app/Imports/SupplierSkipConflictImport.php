<?php

namespace App\Imports;

use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class SupplierSkipConflictImport implements ToCollection, WithHeadingRow
{
    protected $supplier_id;
    public function __construct($data)
    {
        $this->supplier_id = $data;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            $layup = Layup::firstOrCreate(
                [
                    'supplier_id' => $this->supplier_id,
                    'name'        => $row['layup_name']
                ],
                [
                    'grade'   => $row['layup_grade'],
                    'species' => $row['species'],
                    'status'  => $row['status'],
                ]
            );

            Layer::create([
                'layup_id'     => $layup->id,
                'layer_order' => $row['layer_order'],
                'thickness'   => $row['thickness'],
                'width'       => $row['width'],
                'angle'       => $row['angle'],
                'grade'       => $row['grade'],
            ]);
        }
    }
}
