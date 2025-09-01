<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Cita;
use App\Models\Historial;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Totales
        $totalPacientes  = Paciente::count();
        $citasHoy        = Cita::whereDate('fecha_hora', Carbon::today())->count();
        $totalHistorials = Historial::count();

        // Citas del día con paciente
        $citasHoyDetalle = Cita::whereDate('fecha_hora', Carbon::today())
                               ->with('paciente')
                               ->orderBy('fecha_hora')
                               ->get();

        // Últimos 5 pacientes registrados
        $ultimosPacientes = Paciente::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalPacientes',
            'citasHoy',
            'totalHistorials',
            'citasHoyDetalle',
            'ultimosPacientes'
        ));
    }
}