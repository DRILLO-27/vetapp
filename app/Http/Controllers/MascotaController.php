<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\User;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    public function index()
    {
        $mascotas = Mascota::with('owner')->paginate(10);
        return view('mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        $owners = User::all();
        return view('mascotas.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'especie' => 'required',
            'owner_id' => 'required|exists:users,id',
        ]);

        Mascota::create($request->all());
        return redirect()->route('mascotas.index')->with('success', 'Mascota creada correctamente');
    }

    public function edit(Mascota $mascota)
    {
        $owners = User::all();
        return view('mascotas.edit', compact('mascota', 'owners'));
    }

    public function update(Request $request, Mascota $mascota)
    {
        $mascota->update($request->all());
        return redirect()->route('mascotas.index')->with('success', 'Mascota actualizada');
    }

    public function destroy(Mascota $mascota)
    {
        $mascota->delete();
        return redirect()->route('mascotas.index')->with('success', 'Mascota eliminada');
    }
}
