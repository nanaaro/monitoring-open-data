<?php

namespace App\Imports;

use App\Models\ApiSource;
use App\Models\Organization;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ApiSourceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
         $org = Organization::firstOrCreate(
            ['id' => $row['organization_id']],
            [
                'name'  => $row['name'],
                'title' => $row['name'],
            ]);


        return new ApiSource([
            'organization_id' => $org->id,
            'name'            => $row['name'],
            'api_url'         => $row['api_url'],
        ]);
    }
}
