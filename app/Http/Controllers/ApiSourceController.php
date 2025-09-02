<?php

namespace App\Http\Controllers;

use App\Models\ApiSource;
use App\Models\Organization;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApiSourceTemplateExport;
use App\Imports\ApiSourceImport;


class ApiSourceController extends Controller
{
    public function index(Request $request)
    {
        // query api_sources
        $query = ApiSource::query();

        // filter berdasarkan name
        if ($request->filled('name')) {
            $query->where('name', $request->name);
        }

        // ambil data api_sources dengan pagination
        $api_sources = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        // ambil semua api_sources buat dropdown (distinct name biar ga dobel)
        $names = ApiSource::select('name')->distinct()->orderBy('name')->pluck('name');

        return view('settings', compact('api_sources', 'names'));
    }

    public function downloadTemplate()
    {
        return Excel::download(new ApiSourceTemplateExport, 'Template OPD.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        Excel::import(new ApiSourceImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimport!');
    }

    public function show()
    {
        $api_sources = ApiSource::all();
        return view('settings', compact('api_sources'));
    }
}

