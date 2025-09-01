<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Pacientes</h1>
                <a href="{{ route('pacientes.create') }}" class="btn btn-primary">+ Nuevo Paciente</a>
            </div>

            <!-- Buscador -->
            <div class="mb-4">
                <input  type="text"
                        id="buscador"
                        placeholder="Buscar por nombre, apellido o C.I."
                        class="input input-bordered w-full md:w-1/3" />
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto bg-base-100 shadow-xl rounded-lg">
                <table class="table table-zebra w-full" id="tabla-pacientes">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>C.I.</th>
                            <th>Celular</th>
                            <th>Edad</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacientes as $p)
                        <tr class="fila">
                            <td class="nombre">{{ $p->nombres }} {{ $p->apellidos }}</td>
                            <td class="ci">{{ $p->ci }}</td>
                            <td>{{ $p->celular }}</td>
                            <td>{{ $p->edad }} años</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="{{ route('pacientes.show', $p) }}" class="btn btn-xs btn-info">Ver</a>
                                    <a href="{{ route('pacientes.edit', $p) }}" class="btn btn-xs btn-warning">Editar</a>
                                    <form action="{{ route('pacientes.destroy', $p) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('¿Está seguro?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-error">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $pacientes->links() }}
        </div>
    </div>

    <!-- Script de búsqueda -->
    <script>
        document.getElementById('buscador').addEventListener('input', function () {
            const texto = this.value.toLowerCase();
            document.querySelectorAll('#tabla-pacientes .fila').forEach(fila => {
                const nombre = fila.querySelector('.nombre').textContent.toLowerCase();
                const ci     = fila.querySelector('.ci').textContent.toLowerCase();
                fila.style.display = (nombre.includes(texto) || ci.includes(texto)) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>