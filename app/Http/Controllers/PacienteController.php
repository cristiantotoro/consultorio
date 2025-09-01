<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    /* Lista de pacientes */
    public function index()
    {
        $pacientes = Paciente::latest()->paginate(10);
        return view('pacientes.index', compact('pacientes'));
    }

    /* Formulario de alta */
    public function create()
    {
        return view('pacientes.create');
    }

    /* Guardar nuevo paciente */
    public function store(Request $request)
    {
        $request->validate([
            'nombres'          => 'required|string|max:60',
            'apellidos'        => 'required|string|max:60',
            'ci'               => 'required|string|max:20|unique:pacientes,ci',
            'fecha_nacimiento' => 'required|date',
            'edad'             => 'required|integer|min:0',
            'ocupacion'        => 'required|string|max:100',
            'procedencia'      => 'required|string|max:100',
            'sexo'             => 'required|in:M,F',
            'estado_civil'     => 'required|in:S,C,D',
            'celular'          => 'required|string|max:20',
            'zona'             => 'required|string|max:100',
            'direccion'        => 'required|string|max:255',
            'responsable'      => 'nullable|string|max:100',
        ]);

        Paciente::create($request->all());

        return redirect()->route('pacientes.index')
                         ->with('success', 'Paciente registrado correctamente.');
    }

    /* Ver ficha completa */
    public function show(Paciente $paciente)
    {
        return view('pacientes.show', compact('paciente'));
    }

    /* Editar */
    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    /* Actualizar */
    public function update(Request $request, Paciente $paciente)
    {
        $request->validate([
            'nombres'          => 'required|string|max:60',
            'apellidos'        => 'required|string|max:60',
            'ci'               => 'required|string|max:20|unique:pacientes,ci,' . $paciente->id,
            'fecha_nacimiento' => 'required|date',
            'edad'             => 'required|integer|min:0',
            'ocupacion'        => 'required|string|max:100',
            'procedencia'      => 'required|string|max:100',
            'sexo'             => 'required|in:M,F',
            'estado_civil'     => 'required|in:S,C,D',
            'celular'          => 'required|string|max:20',
            'zona'             => 'required|string|max:100',
            'direccion'        => 'required|string|max:255',
            'responsable'      => 'nullable|string|max:100',
        ]);

        $paciente->update($request->all());

        return redirect()->route('pacientes.index')
                         ->with('success', 'Paciente actualizado.');
    }

    /* Eliminar */
    public function destroy(Paciente $paciente)
    {
        $paciente->delete();
        return redirect()->route('pacientes.index')
                         ->with('success', 'Paciente eliminado.');
    }
}