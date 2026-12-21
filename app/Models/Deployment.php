<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Deployment extends Model
{
    protected $fillable = [
        'project_id',
        'action',
        'status',
        'log',
        'finished_at'
    ];

    #[Override]
    protected function casts()
    {
        return [
            'finished_at' => 'datetime'
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
