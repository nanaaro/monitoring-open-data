<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Resource extends Model
{
    use HasUuids;

    protected $table = 'resources';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    
    protected $fillable = [
        'id',
        'package_id',
        'name',
        'description',
        'format',
        'mimetype',
        'url',
        'size',
        'position',
        'state',
        'created',
        'last_modified',
        'metadata_modified',
        'url_type',
    ];

    protected $casts = [
    'created' => 'datetime',
    'last_modified' => 'datetime',
    'metadata_modified' => 'datetime',
    ];


    public function dataset()
    {
        return $this->belongsTo(Dataset::class, 'package_id', 'id');
    }
}
