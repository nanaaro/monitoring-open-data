<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Tag extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'display_name',
        'state',
        'vocabulary_id',
    ];

    public function datasets()
    {
        return $this->belongsToMany(Dataset::class, 'dataset_tags', 'tag_id', 'dataset_id');
    }
}
