<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $departments = Department::latest()->get();
        // return view('departments.index', compact('departments'));
        
        $response = Http::get(env('API_URL') . '/department');
        $departments = $response->json()['departments'];
        return view('departments.index', compact('departments'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $data = $request->validate([
        //     'nama_department' => 'required|string|max:255'
        // ]);

        // Department::create($data);

        // return redirect('/departments')->with('success', 'Department Berhasil Ditambahkan');
        
        Http::post(env('API_URL') . '/department', [
            'nama_department' => $request->nama_department
            ]);

        return redirect('/departments')->with('success', 'Department Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // return view('departments.edit', [
        //     'department' => $department
        // ]);

        $response = Http::get(env('API_URL') . "/department/$id");
        $department = $response->json()['department'];
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $data = $request->validate([
        //     'nama_department' => 'required|string|max:255'
        // ]);

        // $department->update($data);

        // return redirect('/departments')->with('success', 'Department Berhasil Diupdate');
        
        Http::put(env('API_URL') . "/department/$id", [
            'nama_department' => $request->nama_department
            ]);
            
        return redirect('/departments')->with('success', 'Department Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $department->delete();

        // return redirect('/departments')->with('success', 'Data Berhasil Dihapus');
        
        Http::delete(env('API_URL') . "/department/$id");
        return redirect('/departments')->with('success', 'Data Berhasil Dihapus');

    }
}
