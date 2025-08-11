<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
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
        
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama_motor' => 'required|string|max:255',
        'harga_motor' => 'required|numeric',
        'tahun_motor' => 'required|integer',
        'km_motor' => 'required|integer',
        'gambar_motor' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('gambar_motor')) {
        $path = $request->file('gambar_motor')->store('motor_images', 'public');
        $validatedData['gambar_motor'] = $path;
    }

    Motor::create($validatedData);
    return redirect('/');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $motor = Motor::findOrFail($id);
        return view('motor.edit', compact('motor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $motor = Motor::findOrFail($id);

        $validatedData = $request->validate([
            'nama_motor' => 'required|string|max:255',
            'harga_motor' => 'required|numeric',
            'tahun_motor' => 'required|integer',
            'km_motor' => 'required|integer',
            'gambar_motor' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar_motor')) {
            $path = $request->file('gambar_motor')->store('motor_images', 'public');
            $validatedData['gambar_motor'] = $path;
        }

        $motor->update($validatedData);
        return redirect("/");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $motor = Motor::findOrFail($id);
        $motor->delete();
        
        return redirect('/')->with('success', 'Motor deleted successfully.');
    }
}
