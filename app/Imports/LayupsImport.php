<?php

namespace App\Imports;

use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LayupsImport implements ToCollection, WithHeadingRow
{

    protected $supplier_id;
    public function __construct($data) {
        $this->supplier_id = $data;
    }



    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            Layup::create([
                'supplier_id' => $this->supplier_id,
                'name' => $row['layup_name'],
                'species' => $row['species'],
                'grade' => $row['layup_grade'],
                'status' => $row['status']
            ]);
        }
    }
}
