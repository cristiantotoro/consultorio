<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Historiales Clínicos</h1>

            <!-- Tabla resumen -->
            <div class="overflow-x-auto bg-base-100 shadow-xl rounded-lg">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Última actualización</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($historials as $h)
                        <tr>
                            <td>{{ $h->paciente->nombres }} {{ $h->paciente->apellidos }}</td>
                            <td>{{ $h->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right space-x-2">
                                <a href="{{ route('historials.show', $h) }}" class="btn btn-xs btn-info">Ver</a>
                                <a href="{{ route('historials.edit', $h) }}" class="btn btn-xs btn-warning">Editar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $historials->links() }}
            </div>
        </div>
    </div>
</x-app-layout>