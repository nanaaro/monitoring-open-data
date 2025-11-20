<?php

namespace App\Http\Controllers;

use App\Models\ApiSource;
use App\Models\Organization;
use App\Models\Dataset;
use App\Models\Resource;
use App\Models\Tag;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApiSourceTemplateExport;
use App\Exports\ApiSourcesExport;
use App\Imports\ApiSourceImport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ApiSourceController extends Controller
{
    // Tampilkan halaman settings dengan filter OPD
   public function index(Request $request)
    {
        $query = ApiSource::query();

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // table (paginate)
        $api_sources = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        // dropdown
        $names = ApiSource::select('organization_id', 'name')
            ->distinct()
            ->orderBy('name', 'asc')
            ->get();

        return view('settings', compact('api_sources', 'names'));
    }

    // Download template Excel
    public function downloadTemplate()
    {
        return Excel::download(new ApiSourceTemplateExport, 'Template OPD.xlsx');
    }

    // Import Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        Excel::import(new ApiSourceImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data berhasil diimport!');
    }

    public function syncById($id)
    {
        $source = ApiSource::findOrFail($id);

        try {
            $this->processSource($source);

            return redirect()->back()->with('success', "Data dari {$source->name} berhasil diambil dan disimpan ke database.");
        } catch (\Throwable $e) {
            Log::error("syncById error: " . $e->getMessage());

            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Sinkronisasi API berdasarkan OPD (organization_id)
    public function sync(Request $request, $id)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
        ]);{
        $source = ApiSource::findOrFail($id);

        try {
            $this->processSource($source);

            return response()->json([
                'success' => true,
                'message' => "Data dari {$source->opd_name} berhasil diambil dan disimpan ke database."
            ]);
            } catch (\Throwable $e) {
                Log::error('AmbilDataBySource error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi error: ' . $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Proses pengambilan data dari 1 sumber API
     */
    private function processSource(ApiSource $source)
    {
        $rows = 100;
        $start = 0;
        $total = null;

        do {
            $url = $source->api_url . "&start={$start}&rows={$rows}";
            // NB: pastikan api_url sudah ada query `?fq=organization:xxx`

            $response = Http::timeout(60)->withoutVerifying()->get($url);

            if (!$response->successful()) {
                Log::error("Gagal ambil data dari {$url}, status: {$response->status()}, body: " . $response->body());
                break;
            }

            $jsonData = $response->json();
            $total = $total ?? ($jsonData['result']['count'] ?? $jsonData['result']['total'] ?? 0);
            $results = $jsonData['result']['results'] ?? [];

            if (empty($results)) break;

            foreach ($results as $item) {
                // === Organization
                $orgData = $item['organization'] ?? [];
                $org = Organization::updateOrCreate(
                    ['id' => $orgData['id'] ?? Str::uuid()],
                    [
                        'name'            => $orgData['name'] ?? '',
                        'title'           => $orgData['title'] ?? '',
                        'description'     => $orgData['description'] ?? '',
                        'image_url'       => $orgData['image_url'] ?? '',
                        'created_at_api'  => $orgData['created'] ?? null,
                        'is_organization' => $orgData['is_organization'] ?? true,
                        'approval_status' => $orgData['approval_status'] ?? '',
                        'state'           => $orgData['state'] ?? '',
                        'api_url'         => $source->api_url,
                    ]
                );

                // === Dataset
                $dataset = Dataset::updateOrCreate(
                    ['id' => $item['id'] ?? Str::uuid()],
                    [
                        'name'             => $item['name'] ?? '',
                        'title'            => $item['title'] ?? '',
                        'notes'            => $item['notes'] ?? '',
                        'author'           => $item['author'] ?? '',
                        'author_email'     => $item['author_email'] ?? '',
                        'creator_user_id'  => $item['creator_user_id'] ?? null,
                        'isopen'           => $item['isopen'] ?? false,
                        'license_id'       => $item['license_id'] ?? '',
                        'license_title'    => $item['license_title'] ?? '',
                        'maintainer'       => $item['maintainer'] ?? '',
                        'maintainer_email' => $item['maintainer_email'] ?? '',
                        'metadata_created' => $item['metadata_created'] ?? null,
                        'metadata_modified'=> $item['metadata_modified'] ?? null,
                        'num_resources'    => $item['num_resources'] ?? 0,
                        'num_tags'         => $item['num_tags'] ?? 0,
                        'private'          => $item['private'] ?? false,
                        'state'            => $item['state'] ?? '',
                        'organization_id'  => $org->id,
                        'owner_org'        => $item['owner_org'] ?? '',
                        'type'             => $item['type'] ?? '',
                        'url'              => $item['url'] ?? '',
                        'version'          => $item['version'] ?? '',
                    ]
                );

                // === Resources
                if (!empty($item['resources'])) {
                    foreach ($item['resources'] as $res) {
                        Resource::updateOrCreate(
                            ['id' => $res['id'] ?? Str::uuid()],
                            [
                                'package_id'        => $dataset->id,
                                'name'              => $res['name'] ?? '',
                                'description'       => $res['description'] ?? '',
                                'format'            => $res['format'] ?? '',
                                'mimetype'          => $res['mimetype'] ?? '',
                                'url'               => $res['url'] ?? '',
                                'size'              => $res['size'] ?? null,
                                'position'          => $res['position'] ?? null,
                                'state'             => $res['state'] ?? '',
                                'created'           => $res['created'] ?? null,
                                'last_modified'     => $res['last_modified'] ?? null,
                                'metadata_modified' => $res['metadata_modified'] ?? null,
                                'url_type'          => $res['url_type'] ?? '',
                            ]
                        );
                    }
                }

                // === Tags
                if (!empty($item['tags'])) {
                    $tagIds = [];
                    foreach ($item['tags'] as $tagData) {
                        $tag = Tag::updateOrCreate(
                            ['id' => $tagData['id'] ?? Str::uuid()],
                            [
                                'name'          => $tagData['name'] ?? '',
                                'display_name'  => $tagData['display_name'] ?? '',
                                'state'         => $tagData['state'] ?? '',
                                'vocabulary_id' => $tagData['vocabulary_id'] ?? null,
                            ]
                        );
                        $tagIds[] = $tag->id;
                    }
                    $dataset->tags()->sync($tagIds);
                }
            }

            $start += $rows;
            if ($start < $total) {
                usleep(200000); // jeda 0.2 detik biar tidak terlalu berat
            }

        } while ($start < $total);
    }
}
