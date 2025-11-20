<?php

namespace App\Http\Controllers;

use App\Models\ApiSource;
use App\Models\Dataset;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class APIController extends Controller
{
    public function syncById(int $id, $returnJson = true)
    {
        $result = $this->doSync($id);

        if ($returnJson) {
            return response()->json($result);
        }

        return $result;
    }

    private function doSync(int $id)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $source = ApiSource::findOrFail($id);

        $response = Http::withoutVerifying()->get($source->api_url);

        if (!$response->ok()) {
            return ['error' => 'Fetch CKAN API failed'];
        }

        $data = $response->json();
        $count = $data['result']['count'] ?? 0;

        if ($count === 0) {
            return ['message' => 'Tidak ada data untuk disinkronkan'];
        }

        $start = 0;
        $rows = 100;

        do {
            $response = Http::withoutVerifying()->get($source->api_url, [
                'rows' => $rows,
                'start' => $start,
            ]);

            if (!$response->ok()) break;

            $data = $response->json();
            $results = $data['result']['results'] ?? [];

            foreach ($results as $dataset) {
                // === ORGANIZATION ===
                if (!empty($dataset['organization']) && is_array($dataset['organization'])) {
                    Organization::updateOrCreate(
                        ['id' => $dataset['organization']['id']],
                        [
                            'name' => $dataset['organization']['name'] ?? '',
                            'title' => $dataset['organization']['title'] ?? '',
                            'description' => $dataset['organization']['description'] ?? null,
                            'image_url' => $dataset['organization']['image_url'] ?? null,
                            'created' => $dataset['organization']['created'] ?? null,
                            'is_organization' => $dataset['organization']['is_organization'] ?? true,
                            'approval_status' => $dataset['organization']['approval_status'] ?? null,
                            'state' => $dataset['organization']['state'] ?? null,
                        ]
                    );
                }

                // === DATASET ===
                $ds = Dataset::updateOrCreate(
                    ['id' => $dataset['id'] ?? Str::uuid()->toString()],
                    [
                        'name' => $dataset['name'] ?? '',
                        'title' => $dataset['title'] ?? '',
                        'notes' => $dataset['notes'] ?? null,
                        'author' => $dataset['author'] ?? null,
                        'author_email' => $dataset['author_email'] ?? null,
                        'creator_user_id' => $dataset['creator_user_id'] ?? null,
                        'isopen' => $dataset['isopen'] ?? false,
                        'license_id' => $dataset['license_id'] ?? null,
                        'license_title' => $dataset['license_title'] ?? null,
                        'maintainer' => $dataset['maintainer'] ?? null,
                        'maintainer_email' => $dataset['maintainer_email'] ?? null,
                        'metadata_created' => $dataset['metadata_created'] ?? null,
                        'metadata_modified' => $dataset['metadata_modified'] ?? null,
                        'num_resources' => $dataset['num_resources'] ?? 0,
                        'num_tags' => $dataset['num_tags'] ?? 0,
                        'private' => $dataset['private'] ?? false,
                        'state' => $dataset['state'] ?? null,
                        'organization_id' => $dataset['organization']['id'] ?? null,
                        'owner_org' => $dataset['owner_org'] ?? null,
                        'type' => $dataset['type'] ?? null,
                        'url' => $dataset['url'] ?? null,
                        'version' => $dataset['version'] ?? null,
                    ]
                );

                // === RESOURCES ===
                if (!empty($dataset['resources'])) {
                    foreach ($dataset['resources'] as $res) {
                        Resource::updateOrCreate(
                            ['id' => $res['id'] ?? Str::uuid()->toString()],
                            [
                                'package_id' => $ds->id,
                                'name' => $res['name'] ?? '',
                                'description' => $res['description'] ?? null,
                                'format' => $res['format'] ?? null,
                                'mimetype' => $res['mimetype'] ?? null,
                                'url' => $res['url'] ?? null,
                                'size' => $res['size'] ?? null,
                                'position' => $res['position'] ?? null,
                                'state' => $res['state'] ?? null,
                                'created' => $res['created'] ?? null,
                                'last_modified' => $res['last_modified'] ?? null,
                                'metadata_modified' => $res['metadata_modified'] ?? null,
                                'url_type' => $res['url_type'] ?? null,
                            ]
                        );
                    }
                }

                // === TAGS ===
                if (!empty($dataset['tags'])) {
                    foreach ($dataset['tags'] as $tag) {
                        Tag::updateOrCreate(
                            ['id' => $tag['id'] ?? Str::uuid()->toString()],
                            [
                                'name' => $tag['name'] ?? '',
                                'display_name' => $tag['display_name'] ?? '',
                                'state' => $tag['state'] ?? null,
                                'vocabulary_id' => $tag['vocabulary_id'] ?? null,
                            ]
                        );
                        $ds->tags()->syncWithoutDetaching([$tag['id']]);
                    }
                }
            }

            $start += $rows;
        } while ($start < $count);

        return ['message' => "Sync completed for {$source->name}"];
    }
}
