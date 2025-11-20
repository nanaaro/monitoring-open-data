<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apisource extends Model
{
    use HasFactory;
    protected $table = 'api_sources';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    

    protected $fillable = [
        'id',
        'organization_id',
        'name',
        'api_url',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }
}
