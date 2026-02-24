<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $query = Employee::with(['department', 'position'])->latest()->paginate(5);
        // $employees = $query;
        // return view('employees.index', compact('employees'));
        
        $response = Http::get(env('API_URL') . '/employee');
        $employees = $response->json()['employee'];
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $departments = Department::all();
        // $positions = Position::all();

        // return view('employees.create', compact('departments', 'positions'));
        
        $departmentResponse = Http::get(env('API_URL') . "/department");
        $positionResponse = Http::get(env('API_URL') . "/position");
        
        $departments = $departmentResponse->json()['departments'];
        $positions = $positionResponse->json()['position'];
        
        return view('employees.create', compact('departments', 'positions'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $data = $request->validate([
        //     'nama' => 'required|string|max:255',
        //     'email' => 'required|email|unique:employees,email',
        //     'no_hp' => 'required|string|max:20',
        //     'department_id' => 'required|integer|exists:departments,id',
        //     'position_id' => 'required|integer|exists:positions,id',
        //     'tanggal_masuk' => 'required|date'
        // ]);


        // Employee::create($data);

        // return redirect('/employees')->with('success', 'Karyawan Berhasil Ditambahkan');
        
        Http::post(env('API_URL') . '/employee', [
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'department_id' => $request->department_id,
            'position_id' => $request->position_id,
            'tanggal_masuk' => $request->tanggal_masuk
        ]);
        
        return redirect('/employees')->with('success', 'Karyawan Berhasil Ditambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // $departments = Department::all();
        // $positions = Position::all();

        // return view('employees.edit', [
        //     'departments' => $departments,
        //     'positions' => $positions,
        //     'employee' => $employee
        // ]);

        $employeeResponse = Http::get(env('API_URL') . "/employee/$id");
        $departmentResponse = Http::get(env('API_URL') . "/department");
        $positionResponse = Http::get(env('API_URL') . "/position");

        $employee = $employeeResponse->json()['karyawan'];
        $department = $departmentResponse->json()['departments'];
        $position = $positionResponse->json()['position'];

        return view('employees.edit', compact('employee', 'department', 'position'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $data = $request->validate([
        //     'nama' => 'required|string|max:255',
        //     'email' => 'required|email',
        //     'no_hp' => 'required|string|max:20',
        //     'department_id' => 'required|integer|exists:departments,id',
        //     'position_id' => 'required|integer|exists:positions,id',
        //     'tanggal_masuk' => 'required|date'
        // ]);

        // $employee->update($data);

        // return redirect('/employees')->with('success', 'Data Berhasil Diperbarui');
        
        Http::put(env('API_URL') . "/employee/$id", [
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'department_id' => $request->department_id,
            'position_id' => $request->position_id,
            'tanggal_masuk' => $request->tanggal_masuk
        ]);
            
        return redirect('/employees')->with('success', 'Data Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $employee->delete();

        // return redirect('/employees')->with('success', 'Data Berhasil Dihapus');
        
        Http::delete(env('API_URL') . "/employee/$id");
        return redirect('/employees')->with('success', 'Data Berhasil Dihapus');

    }
}
