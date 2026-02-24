<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // $department = Department::count();
    // $position = Position::count();
    // $employee = Employee::count();

    public function index(){
        return response()->json([
            'status' => true,
            'department' => Department::count(),
            'position' => Position::count(),
            'employee' => Employee::count()
        ]);
    }
}
