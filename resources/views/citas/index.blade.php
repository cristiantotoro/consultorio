<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Citas</h1>
                <a href="{{ route('citas.create') }}" class="btn btn-primary">+ Nueva Cita</a>
            </div>

            <!-- Buscador rápido -->
            <div class="mb-4">
                <input type="text" id="buscador" placeholder="Buscar por paciente o motivo…"
                       class="input input-bordered w-full md:w-1/3">
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto bg-base-100 shadow-xl rounded-lg">
                <table class="table table-zebra w-full" id="tabla-citas">
                    <thead>
                        <tr>
                            <th>Fecha y hora</th>
                            <th>Paciente</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $cita)
                        <tr class="fila">
                            <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td class="paciente">{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                            <td class="motivo">{{ $cita->motivo }}</td>
                            <td>
                                <span class="badge badge-sm
                                    @if($cita->estado == 'Completada') badge-success
                                    @elseif($cita->estado == 'Cancelada') badge-error
                                    @else badge-warning @endif">
                                    {{ $cita->estado }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="{{ route('citas.show', $cita) }}" class="btn btn-xs btn-info">Ver</a>
                                    <a href="{{ route('citas.edit', $cita) }}" class="btn btn-xs btn-warning">Editar</a>

                                    <form action="{{ route('citas.destroy', $cita) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('¿Está seguro de eliminar esta cita?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-error">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No hay citas registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="mt-4">
                {{ $citas->links() }}
            </div>
        </div>
    </div>

    <!-- Script de búsqueda rápida -->
    <script>
        document.getElementById('buscador').addEventListener('input', function () {
            const texto = this.value.toLowerCase();
            document.querySelectorAll('#tabla-citas .fila').forEach(fila => {
                const paciente = fila.querySelector('.paciente').textContent.toLowerCase();
                const motivo   = fila.querySelector('.motivo').textContent.toLowerCase();
                fila.style.display = (paciente.includes(texto) || motivo.includes(texto)) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>