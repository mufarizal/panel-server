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
        'status'
    ];
}
