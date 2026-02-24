<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $positions = Position::with('department')->latest()->get();
        // return view('positions.index', compact('positions'));
        
        $response = Http::get(env('API_URL') . '/position');
        $positions = $response->json()['position'];
        return view('positions.index', compact('positions'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $department = Department::all();
        // return view('positions.create', compact('department'));

        $response = Http::get(env('API_URL') . '/department');
        $department = $response->json()['departments'];
        return view('positions.create', compact('department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $data = $request->validate([
        //     'nama_jabatan' => 'required',
        //     'department_id' => 'required|exists:departments,id'
        // ]);

        // Position::create($data);

        // return redirect('/positions')->with('success', 'Jabatan Berhasil Ditambahkan');
        
        Http::post(env('API_URL') . '/position', [
            'nama_jabatan' => $request->nama_jabatan,
            'department_id' => $request->department_id
        ]);
            
        return redirect('/positions')->with('success', 'Jabatan Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // $department = Department::all();
        // return view('positions.edit', [
        //     'department' => $department,
        //     'position' => $position
        // ]);

        $positionResponse = Http::get(env('API_URL') . "/position/$id");
        $position = $positionResponse->json()['position'];

        $departmentResponse = Http::get(env('API_URL') . "/department");
        $department = $departmentResponse->json()['departments'];

        return view('positions.edit', compact('position', 'department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $data = $request->validate([
        //     'nama_jabatan' => 'required',
        //     'department_id' => 'required|exists:departments,id'
        // ]);

        // $position->update($data);

        // return redirect('/positions')->with('success', 'Jabatan Berhasil Diperbarui');
        
        Http::put(env('API_URL') . "/position/$id", [
            'nama_jabatan' => $request->nama_jabatan,
            'department_id' => $request->department_id
        ]);
            
        return redirect('/positions')->with('success', 'Jabatan Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $position->delete();

        // return redirect('/positions')->with('success', 'Jabatan Berhasil Dihapus');
        
        Http::delete(env('API_URL') . "/position/$id");

        return redirect('/positions')->with('success', 'Jabatan Berhasil Dihapus');
    }
}
