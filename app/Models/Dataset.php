<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\Resource;
use App\Models\Organization;
use App\Models\Tag;

class Dataset extends Model
{
    use HasUuids;

    protected $table = 'datasets';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'title',
        'notes',
        'author',
        'author_email',
        'creator_user_id',
        'isopen',
        'license_id',
        'license_title',
        'maintainer',
        'maintainer_email',
        'metadata_created',
        'metadata_modified',
        'num_resources',
        'num_tags',
        'private',
        'state',
        'organization_id',
        'owner_org',
        'type',
        'url',
        'version',
    ];

    protected $casts = [
        'metadata_created' => 'datetime',
        'metadata_modified' => 'datetime',
        'isopen' => 'boolean',
        'private' => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function resources()
    {
        return $this->hasMany(Resource::class, 'package_id', 'id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'dataset_tags', 'dataset_id', 'tag_id');
}
}
