<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    // public function index(){
    //     return view('dashboard',[
    //         'departments' => Department::count(),
    //         'positions' => Position::count(),
    //         'employees' => Employee::count()
    //     ]);
    // }
    
    public function index()
    {
        $response = Http::get(env('API_URL') . '/dashboard');
        $department = $response->json()['department'];
        $position = $response->json()['position'];
        $employee = $response->json()['employee'];

        return view('dashboard', compact('department', 'position', 'employee'));
    }
}
