<?php

namespace App\Imports;

use App\Models\ApiSource;
use App\Models\Organization;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ApiSourceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $orgId = trim($row['organization_id']);

        // Kalau organizations masih kosong, buat otomatis
        $org = Organization::firstOrCreate(
            ['id' => $orgId],
            [
                'name'  => $row['name'],
                'title' => $row['name'],      
                'state' => 'active',
            ]
        );

        // Lalu buat / update api_sources
        return ApiSource::updateOrCreate(
            ['organization_id' => $org->id],
            [
                'id'      => Str::uuid()->toString(),
                'name'    => trim($row['name']),
                'api_url' => trim($row['api_url']),
            ]
        );
    }
}
