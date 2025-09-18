<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projects extends Model
{
    protected $table = 'projects';
    protected $fillable = ['project_name', 'department_id', 'deadline'];
    public $timestamps = false;

    public function department()
    {
        return $this->belongsTo(departments::class, 'department_id');
    }

    public function employees()
    {
        return $this->hasManyThrough(employees::class, departments::class, 'id', 'department_id', 'department_id', 'id');
    }
}
