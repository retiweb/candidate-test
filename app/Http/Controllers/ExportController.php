<?php

namespace App\Http\Controllers;

use App\Exports\FullSuppliersExport;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    //

    public function export_by_supplier($supplier_id){
        $supplier = Supplier::find($supplier_id);
        return Excel::download(new FullSuppliersExport($supplier_id), $supplier->name.'_export.xlsx');
    }
}
