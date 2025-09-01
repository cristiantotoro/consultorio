<?php

namespace App\Http\Controllers;

use App\Models\Historial;
use App\Models\Paciente;
use Illuminate\Http\Request;

class HistorialController extends Controller
{
    /* 1. Listado paginado */
    public function index()
    {
        $historials = Historial::with('paciente')->latest()->paginate(10);
        return view('historials.index', compact('historials'));
    }

    /* 2. Formulario de creación */
    public function create()
    {
        $pacientes = Paciente::orderBy('apellidos')->orderBy('nombres')->get();
        return view('historials.create', compact('pacientes'));
    }

    /* 3. Guardar nuevo historial */
    public function store(Request $request)
    {
        $request->validate([
            'paciente_id'   => 'required|exists:pacientes,id',
            'anamnesis'     => 'required|array',
            'antecedentes'  => 'required|array',
            'odontograma'   => 'required|array',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        Historial::create([
            'paciente_id'   => $request->paciente_id,
            'anamnesis'     => $request->anamnesis,
            'antecedentes'  => $request->antecedentes,
            'odontograma'   => $request->odontograma,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('historials.index')
                         ->with('success', 'Historial registrado correctamente.');
    }

    /* 4. Ver historial */
    public function show(Historial $historial)
    {
        return view('historials.show', compact('historial'));
    }

    /* 5. Formulario de edición */
    public function edit(Historial $historial)
    {
        $pacientes = Paciente::orderBy('apellidos')->orderBy('nombres')->get();
        return view('historials.edit', compact('historial', 'pacientes'));
    }

    /* 6. Actualizar historial */
    public function update(Request $request, Historial $historial)
    {
        $request->validate([
            'paciente_id'   => 'required|exists:pacientes,id',
            'anamnesis'     => 'required|array',
            'antecedentes'  => 'required|array',
            'odontograma'   => 'required|array',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        $historial->update([
            'paciente_id'   => $request->paciente_id,
            'anamnesis'     => $request->anamnesis,
            'antecedentes'  => $request->antecedentes,
            'odontograma'   => $request->odontograma,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('historials.index')
                         ->with('success', 'Historial actualizado.');
    }

    /* 7. Eliminar historial */
    public function destroy(Historial $historial)
    {
        $historial->delete();
        return redirect()->route('historials.index')
                         ->with('success', 'Historial eliminado.');
    }
}