<?php

namespace App\Http\Controllers;

use App\Imports\SupplierManualReviewImport;
use App\Imports\SupplierOverwriteImport;
use App\Imports\SupplierPreviewImport;
use App\Imports\SupplierSkipConflictImport;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    //

    public function import_by_supplier(Request $request, $supplier_id)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx'
        ]);


        if ($request->simulate_import === 'on') return;

        if ($request->option === 'skip-conflict') {
            Excel::import(
                new SupplierSkipConflictImport($supplier_id),
                $request->file('file')
            );
        }

        if ($request->option === 'overwrite-data') {
            Excel::import(
                new SupplierOverwriteImport($supplier_id),
                $request->file('file')
            );
        }

        if ($request->option === 'manual-review') {
            $supplier = Supplier::find($supplier_id);

            $import = new SupplierManualReviewImport($supplier->id);

            Excel::import($import, $request->file('file'));

            if ($import->hasConflict) {
                return back()->with([
                    'conflict' => true,
                    'conflict_supplier_id' => $supplier->id,
                ]);
            }
        }

        return back()->with('success', 'Layups & Layers imported successfully');
    }
}
