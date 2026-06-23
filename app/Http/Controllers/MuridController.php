<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $murids = Murid::with('nilais')->get();
        return response()->json(['message' => 'Data ditemukan', 'data' => $murids]);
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
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nomer_syahadah' => 'required|string|max:255|unique:murids,nomer_syahadah',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'tanggal_ujian' => 'required|date',
            'tanggal_pengesahan' => 'required|date',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => 'required|string|max:255',
            'jumlah_juz' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('murid_images', 'public');
        }
        $murid = Murid::create([
            'gambar' => $path,
            'nomer_syahadah' => $request->nomer_syahadah,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tanggal_ujian' => $request->tanggal_ujian,
            'tanggal_pengesahan' => $request->tanggal_pengesahan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'jumlah_juz' => $request->jumlah_juz,
        ]);
        return response()->json(['message' => 'Murid created successfully', 'data' => $murid], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Murid $murid, $id)
    {
    $murid = Murid::with('nilais.categori')->findOrFail($id);
    return response()->json(['message' => 'Data ditemukan', 'data' => $murid]);    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Murid $murid)
    {
        //
    }   

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Murid $murid)
    {
        $murid = Murid::find($murid->id);
        if (!$murid) {
            return response()->json(['message' => 'Murid not found'], 404);
        }
        $validator = Validator::make($request->all(), [
            'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nomer_syahadah' => 'string|max:255|unique:murids,nomer_syahadah,' . $murid->id,
            'nama' => 'string|max:255',
            'tanggal_lahir' => 'date',
            'tanggal_ujian' => 'date',
            'tanggal_pengesahan' => 'date',
            'jenis_kelamin' => [Rule::in(['Laki-laki','Perempuan'])],
            'alamat' => 'string|max:255',
            'jumlah_juz' => 'integer',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($murid->gambar);
            $murid->gambar = $request->file('gambar')->store('murid_images', 'public'); 
        }
        $murid->update($request->only([
            'nomer_syahadah',
            'nama',
            'tanggal_lahir',
            'tanggal_ujian',
            'tanggal_pengesahan',
            'jenis_kelamin',
            'alamat',
            'jumlah_juz',
        ]));
        return response()->json(['message' => 'Murid updated successfully', 'data' => $murid->load('nilais.categori')], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Murid $murid)
    {
        $murid = Murid::find($murid->id);
        if (!$murid) {
            return response()->json(['message' => 'Murid not found'], 404);
        }
        Storage::disk('public')->delete($murid->gambar);
        $murid->delete();
        return response()->json(['message' => 'Murid deleted successfully'], 200);
    }

    public function cekdata(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomer_syahadah' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }
        $murid = Murid::where('nomer_syahadah', $request->nomer_syahadah)->first();
        if (!$murid) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['message' => 'Data ditemukan', 'data' => $murid->load('nilais.categori')], 200);
    }
}
