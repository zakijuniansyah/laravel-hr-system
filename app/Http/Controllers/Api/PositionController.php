<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'status' => true,
            'position' => Position::with('department')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return response()->json([
        //     'status' => true,
        //     'department' => Department::all()
        // ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jabatan' => 'required',
            'department_id' => 'required|exists:departments,id'
        ]);

        $data = Position::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil Menambahkan Data Baru',
            'position' => $data
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        return response()->json([
            'status' => true,
            'position' => $position->load('department')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Position $position)
    {
        $data = $request->validate([
            'nama_jabatan' => 'required',
            'department_id' => 'required|exists:departments,id'
        ]);

        $data = $position->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Data Berhasil Diperbarui',
            'position' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        $position->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Berhasil Dihapus'
        ]);
    }
}
