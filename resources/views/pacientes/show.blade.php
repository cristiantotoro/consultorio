<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Ficha del Paciente</h1>

            <!-- Tarjeta de datos -->
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><strong>Nombres:</strong> {{ $paciente->nombres }}</div>
                        <div><strong>Apellidos:</strong> {{ $paciente->apellidos }}</div>
                        <div><strong>C.I.:</strong> {{ $paciente->ci }}</div>
                        <div><strong>Edad:</strong> {{ $paciente->edad }} años</div>
                        <div><strong>Sexo:</strong> {{ $paciente->sexo == 'M' ? 'Masculino' : 'Femenino' }}</div>
                        <div><strong>Estado civil:</strong> {{ $paciente->estado_civil }}</div>
                        <div><strong>Celular:</strong> {{ $paciente->celular }}</div>
                        <div><strong>Ocupación:</strong> {{ $paciente->ocupacion }}</div>
                        <div><strong>Procedencia:</strong> {{ $paciente->procedencia }}</div>
                        <div><strong>Zona:</strong> {{ $paciente->zona }}</div>
                        <div class="md:col-span-2"><strong>Dirección:</strong> {{ $paciente->direccion }}</div>
                        <div class="md:col-span-2"><strong>Responsable / Tutor:</strong> {{ $paciente->responsable ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="mt-6 flex gap-4 justify-end">
                <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('pacientes.index') }}" class="btn btn-neutral">Volver al listado</a>
            </div>
        </div>
    </div>
</x-app-layout>