<?php

namespace App\Imports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\ToModel;

use Maatwebsite\Excel\Concerns\ToArray;

class SupplierPreviewImport implements ToArray
{
    public function array(array $array)
    {
        return $array;
    }
}
