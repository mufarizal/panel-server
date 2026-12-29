<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    protected $fillable = [
        'project_id',
        'hostname',
        'service',
        'zone_id',
        'dns_record_id'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
