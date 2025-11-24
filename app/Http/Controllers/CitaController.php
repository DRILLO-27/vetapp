<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Mascota;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['mascota', 'doctor'])->paginate(10);
        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        return view('citas.create', [
            'mascotas' => Mascota::all(),
            'doctores' => Doctor::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required',
            'doctor_id' => 'required',
            'fecha_hora' => 'required|date'
        ]);

        Cita::create([
            'mascota_id' => $request->mascota_id,
            'doctor_id' => $request->doctor_id,
            'created_by' => auth()->id(),
            'fecha_hora' => $request->fecha_hora,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')->with('success', 'Cita creada');
    }

    public function edit(Cita $cita)
    {
        return view('citas.edit', [
            'cita' => $cita,
            'mascotas' => Mascota::all(),
            'doctores' => Doctor::all(),
        ]);
    }

    public function update(Request $request, Cita $cita)
    {
        $cita->update($request->all());
        return redirect()->route('citas.index')->with('success', 'Cita actualizada');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita eliminada');
    }
}
