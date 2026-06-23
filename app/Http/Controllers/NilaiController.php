<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nilai = Nilai::with(['murid', 'categori'])->get();
        return response()->json(['message' => 'Data ditemukan', 'data' => $nilai], 200);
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
        if(!$request->bearerToken()){
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        if (!request()->user() || request()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $validator = Validator::make($request->all(), [
            'murid_id' => 'required|exists:murids,id',
            'categori_id' => 'required|exists:categoris,id',
            'juz_ke' => 'required|integer|max:30|min:1',
            'nilai' => 'required|integer|max:100|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $nilai = Nilai::create([
            'murid_id' => $request->murid_id,
            'categori_id' => $request->categori_id,
            'juz_ke' => $request->juz_ke,
            'nilai' => $request->nilai,
        ]);
        return response()->json(['message' => 'Nilai created successfully', 'data' => $nilai], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Nilai $nilai)
    {
        return response()->json(['message' => 'Data ditemukan', 'data' => $nilai->load(['murid', 'categori'])], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nilai $nilai)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nilai $nilai)
    {
        $validator = Validator::make($request->all(), [
            'murid_id' => 'required|exists:murids,id',
            'categori_id' => 'required|exists:categoris,id',
            'juz_ke' => 'required|integer|max:30|min:1',
            'nilai' => 'required|integer|max:100|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $nilai = Nilai::find($nilai->id);
        if(!$nilai){
            return response()->json(['message' => 'Nilai not found'], 404);
        }
        $nilai->update([
            'murid_id' => $request->murid_id,
            'categori_id' => $request->categori_id,
            'juz_ke' => $request->juz_ke,
            'nilai' => $request->nilai,
        ]);
        return response()->json(['message' => 'Nilai updated successfully', 'data' => $nilai], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nilai $nilai)
    {
        $nilai = Nilai::find($nilai->id);
        if(!$nilai->exists()){
            return response()->json(['message' => 'Nilai not found'], 404);
        }
        $nilai->delete();
        return response()->json(['message' => 'Nilai deleted successfully'], 200);
    }
}
