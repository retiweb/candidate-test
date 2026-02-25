<?php

namespace App\Exports\Sheets;

use App\Models\Layer;
use Maatwebsite\Excel\Concerns\FromCollection;

class LayersExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Layer::all();
    }
}
