<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employees extends Model
{
    protected $table = 'employee';
    protected $fillable = ['name', 'position', 'department_id'];
    public $timestamps = false;

    public function department()
    {
        return $this->belongsTo(departments::class, 'department_id');
    }
    public function projects()
    {
        return $this->hasManyThrough(Project::class, departments::class, 'id', 'department_id', 'department_id', 'id');
    }

}
