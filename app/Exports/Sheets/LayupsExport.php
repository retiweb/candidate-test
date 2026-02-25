<?php

namespace App\Exports\Sheets;

use App\Models\Layup;
use Maatwebsite\Excel\Concerns\FromCollection;

class LayupsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Layup::all();
    }
}
