<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FullSuppliersExport implements FromCollection, WithHeadings
{
    protected $supplier_id;
    public function __construct($data) {
        $this->supplier_id = $data;
    }

    public function collection()
    {
        $rows = collect();
        $supplier = Supplier::with('layups.layers')->find($this->supplier_id);
        foreach ($supplier->layups as $layup) {
            foreach ($layup->layers as $layer) {
                $rows->push([
                    'layup_name'   => $layup->name,
                    'layup_grade' => $layup->grade,
                    'species'     => $layup->species,
                    'status'      => $layup->status,

                    'layer_order' => $layer->layer_order,
                    'thickness'   => $layer->thickness,
                    'width'       => $layer->width,
                    'angle'       => $layer->angle,
                    'grade'       => $layer->grade,
                ]);
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'layup_name',
            'layup_grade',
            'species',
            'status',
            'layer_order',
            'thickness',
            'width',
            'angle',
            'grade',
        ];
    }
}
