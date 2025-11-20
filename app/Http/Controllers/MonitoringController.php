<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\ApiSource;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApiSourcesExport;

class MonitoringController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id'        => 'nullable|exists:datasets,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'format'            => 'nullable|string|max:255',
            'mimetype'          => 'nullable|string|max:255',
            'url'               => 'nullable|url',
            'size'              => 'nullable|integer',
            'position'          => 'nullable|integer',
            'state'             => 'nullable|string|max:255',
            'created'           => 'nullable|date',
            'last_modified'     => 'nullable|date',
            'metadata_modified' => 'nullable|date',
            'url_type'          => 'nullable|string|max:255',
        ]);

        // Generate UUID manual
        $validated['id'] = (string) Str::uuid();

        // Kalau package_id kosong, pakai dataset pertama yang ada di DB
        if (empty($validated['package_id'])) {
            $defaultDataset = \App\Models\Dataset::first();
            if ($defaultDataset) {
                $validated['package_id'] = $defaultDataset->id;
            }
        }

        $resource = Resource::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Resource berhasil dibuat.',
            'data'    => $resource
        ], 201);
    }

    public function show($id)
    {
        // cari data berdasarkan id
        $resource = Resource::with(['dataset.organization'])->findOrFail($id);

        // lempar ke views/detail.blade.php
        return view('detail', compact('resource'));
    }

public function index(Request $request)
{
    $query = Resource::query()->orderBy('id', 'desc');

    $periodeLabel = "Pilih Periode";

    if ($request->filled('created')) {
        $dateInput = $request->created;

        if (str_contains($dateInput, " to ")) {
            [$start, $end] = explode(" to ", $dateInput);

            $startDate = Carbon::parse("1 " . $start)->startOfMonth();
            $endDate   = Carbon::parse("1 " . $end)->endOfMonth();

            $query->whereBetween('created', [$startDate, $endDate]);

            $periodeLabel = $startDate->format('F Y') . " sampai " . $endDate->format('F Y');
        } else {
            $startDate = Carbon::parse("1 " . $dateInput)->startOfMonth();
            $endDate   = Carbon::parse("1 " . $dateInput)->endOfMonth();

            $query->whereBetween('created', [$startDate, $endDate]);

            $periodeLabel = $startDate->format('F Y');
        }
    }

    // Dropdown OPD
      if ($request->filled('organization_id')) {
    $query->whereHas('dataset', fn($q) =>
        $q->where('organization_id', $request->organization_id)
    );
}

  // Search bar
  if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Ambil resource dengan relasi
    $resources = $query->with(['dataset.organization'])->paginate(10)->withQueryString();

    // Ambil semua OPD untuk dropdown
    $organizations = Organization::orderBy('title', 'asc')->get();

    // Ambil untuk Search
    $organizations = Organization::all();

    return view('monitoring', compact('resources', 'periodeLabel', 'organizations'));
}

public function export(Request $request)
{
   $filters = $request->all();

    // default filename
    $filename = 'dataset.xlsx';

    // Kalau ada filter created
    if (!empty($filters['created'])) {
        $dateInput = $filters['created'];

        if (str_contains($dateInput, " to ")) {
            [$start, $end] = explode(" to ", $dateInput);

            $startDate = \Carbon\Carbon::parse("1 " . $start)->translatedFormat('M-Y');
            $endDate   = \Carbon\Carbon::parse("1 " . $end)->translatedFormat('M-Y');

            $filename = "Dataset periode {$startDate} sampai {$endDate}.xlsx";
        } else {
            $periode = \Carbon\Carbon::parse("1 " . $dateInput)->translatedFormat('M-Y');
            $filename = "Dataset periode {$periode}.xlsx";
        }
    }

    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ApiSourcesExport($filters), $filename);
}
}
