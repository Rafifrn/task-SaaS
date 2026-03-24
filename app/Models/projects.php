<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projects extends Model
{
    protected $fillable = ['name', 'description', 'workspace_id'];

    public function workspace()
    {
        return $this->belongsTo(workspaces::class);
    }
    
    public function tasks()
    {
        return $this->hasMany(tasks::class);
    }
}
