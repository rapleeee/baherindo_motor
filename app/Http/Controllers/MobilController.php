<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\MotorBaherindo;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('motor.create');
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
        $validatedData = $request->validate([
            "nama_motor" => "required|string",
            "harga_motor" => "required|numeric",
            "km_motor" => "required|integer",
            "tahun_motor" => "required|year",
            "gambar_motor" => "image|mimes:jpg,jpeg,png"
        ]);

        if ($request->hasFile('gambar_motor')){
            $path = $request->file('gambar_motor')->store('motorbaherindoImages', 'public');
            $validatedData['gambar_motor'] = $path;
        }

        MotorBaherindo::create($validatedData);
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
