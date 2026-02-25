<?php

namespace App\Imports;

use App\Models\Layer;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LayersImport implements ToCollection, WithHeadingRow
{
    protected $supplier_id;
    public function __construct($data)
    {
        $this->supplier_id = $data;
    }


    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            $layup = Layup::where('supplier_id', $this->supplier_id)
                ->where('name', $row['name'])
                ->first();

            if (!$layup) continue;

            Layer::create(
                [
                    'layup_name' => $layup->name,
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
