<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasUuids;

    protected $table = 'organizations';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'title',
        'description',
        'image_url',
        'created',
        'is_organization',
        'approval_status',
        'state',
    ];

    protected $casts = [
        'created' => 'datetime',
        'is_organization' => 'boolean',
    ];

    public function datasets()
    {
        return $this->hasMany(Dataset::class, 'organization_id', 'id');
    }

     public function apiSources()
    {
        return $this->hasMany(ApiSource::class, 'organization_id', 'id');
    }
}
