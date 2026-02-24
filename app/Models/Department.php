<?php

namespace App\Models;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_department',
        'deskripsi'
    ];

    public function positions(){
        return $this->hasMany(Position::class);
    }

    public function employees(){
        return $this->hasMany(Employee::class);
    }
}
