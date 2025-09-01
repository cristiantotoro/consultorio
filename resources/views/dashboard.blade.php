<x-app-layout>
    <div class="py-8 px-4">
        <h1 class="text-3xl font-bold mb-6">Bienvenida, Dra. Limachi</h1>

        <!-- Estadísticas rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="{{ route('pacientes.index') }}" class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title text-primary">Pacientes</h2>
                    <p class="text-3xl font-bold">{{ $totalPacientes }}</p>
                </div>
            </a>

            <a href="{{ route('citas.index') }}" class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title text-secondary">Citas hoy</h2>
                    <p class="text-3xl font-bold">{{ $citasHoy }}</p>
                </div>
            </a>

            <a href="{{ route('historials.index') }}" class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title text-accent">Historiales</h2>
                    <p class="text-3xl font-bold">Ver todos</p>
                </div>
            </a>
        </div>

        <!-- Acciones rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('pacientes.create') }}" class="btn btn-outline btn-primary w-full">+ Nuevo Paciente</a>
            <a href="{{ route('citas.create') }}" class="btn btn-outline btn-secondary w-full">+ Nueva Cita</a>
            <a href="{{ route('historials.create') }}" class="btn btn-outline btn-accent w-full">+ Nuevo Historial</a>
            <a href="{{ route('citas.index') }}" class="btn btn-outline w-full">Ver todas las citas</a>
        </div>

        <!-- Próximas citas del día -->
        <div class="card bg-base-100 shadow-xl">
            <div class="card-body">
                <h2 class="card-title">Próximas citas de hoy</h2>
                @if($citasHoyDetalle->isEmpty())
                    <p class="text-gray-500">No hay citas programadas para hoy.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-compact">
                            <thead>
                                <tr><th>Hora</th><th>Paciente</th><th>Motivo</th><th>Acción</th></tr>
                            </thead>
                            <tbody>
                                @foreach($citasHoyDetalle as $cita)
                                <tr>
                                    <td>{{ $cita->fecha_hora->format('H:i') }}</td>
                                    <td>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                                    <td>{{ $cita->motivo }}</td>
                                    <td>
                                        <a href="{{ route('citas.show', $cita) }}" class="btn btn-xs btn-info">Ver</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>