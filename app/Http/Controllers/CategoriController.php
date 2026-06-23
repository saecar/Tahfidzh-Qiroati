<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoris = Categori::all();
        return response()->json(['message' => 'Data ditemukan', 'data' => $categoris], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keterangan' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $categori = Categori::create([
            'keterangan' => $request->keterangan,
        ]);
        return response()->json(['message' => 'Categori created successfully', 'data' => $categori], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categori $categori)
    {
        return response()->json(['message' => 'Data ditemukan', 'data' => $categori], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categori $categori)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categori $categori)
    {
        $validator = Validator::make($request->all(), [
            'keterangan' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $categori = Categori::find($categori->id);
        if(!$categori){
            return response()->json(['message' => 'Categori not found'], 404);
        }
        $categori->update([
            'keterangan' => $request->keterangan,
        ]);
        return response()->json(['message' => 'Categori updated successfully', 'data' => $categori], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categori $categori)
    {
        $categori = Categori::find($categori->id);
        if(!$categori){
            return response()->json(['message' => 'Categori not found'], 404);
        }
        $categori->delete();
        return response()->json(['message' => 'Categori deleted successfully'], 200);
    }
}
