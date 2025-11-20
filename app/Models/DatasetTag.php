<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DatasetTag extends Pivot
{
    public $incrementing = false;
    protected $table = 'dataset_tags';
    protected $keyType = 'string';
    public $timestamps = false;
}
