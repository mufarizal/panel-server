<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'folder',
        'type',
        'runtime',
        'port',
        'container_port',
        'status'
    ];

    public function deployments()
    {
        return $this->hasMany(Deployment::class);
    }

    public function domains()
    {
        return $this->hasMany(Domain::class);
    }
}
