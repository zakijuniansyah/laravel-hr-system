<?php

namespace App\Models;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    /** @use HasFactory<\Database\Factories\PositionFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_jabatan',
        'department_id'
    ];

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function employees(){
        return $this->hasMany(Employee::class);
    }
}
