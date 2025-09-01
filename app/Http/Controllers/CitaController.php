<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /* 1. Listado con paginación */
    public function index()
    {
        $citas = Cita::with('paciente')->latest()->paginate(10);
        return view('citas.index', compact('citas'));
    }

    /* 2. Formulario de alta */
    public function create()
    {
        $pacientes = Paciente::orderBy('apellidos')->orderBy('nombres')->get();
        return view('citas.create', compact('pacientes'));
    }

    /* 3. Guardar nueva cita */
    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha_hora'  => 'required|date|after_or_equal:now',
            'motivo'      => 'required|string|max:255',
            'estado'      => 'required|in:Pendiente,Completada,Cancelada',
        ]);

        Cita::create($request->all());

        return redirect()->route('citas.index')
                         ->with('success', 'Cita registrada correctamente.');
    }

    /* 4. Ver detalle */
    public function show(Cita $cita)
    {
        return view('citas.show', compact('cita'));
    }

    /* 5. Formulario de edición */
    public function edit(Cita $cita)
    {
        $pacientes = Paciente::orderBy('apellidos')->orderBy('nombres')->get();
        return view('citas.edit', compact('cita', 'pacientes'));
    }

    /* 6. Actualizar cita */
    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha_hora'  => 'required|date|after_or_equal:now',
            'motivo'      => 'required|string|max:255',
            'estado'      => 'required|in:Pendiente,Completada,Cancelada',
        ]);

        $cita->update($request->all());

        return redirect()->route('citas.index')
                         ->with('success', 'Cita actualizada.');
    }

    /* 7. Eliminar cita */
    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')
                         ->with('success', 'Cita eliminada.');
    }
}