<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Detalles de la Cita</h1>

            <!-- Datos de la cita -->
            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body space-y-3">
                    <p><strong>Paciente:</strong> {{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</p>
                    <p><strong>C.I.:</strong> {{ $cita->paciente->ci }}</p>
                    <p><strong>Fecha y hora:</strong> {{ $cita->fecha_hora->format('d/m/Y H:i') }}</p>
                    <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
                    <p><strong>Estado:</strong>
                        <span class="badge badge-sm
                            @if($cita->estado == 'Completada') badge-success
                            @elseif($cita->estado == 'Cancelada') badge-error
                            @else badge-warning @endif">
                            {{ $cita->estado }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Historial clínico del paciente -->
            @php
                $historial = $cita->paciente->historial()->latest()->first();
            @endphp

            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body">
                    <h2 class="card-title">Historial clínico</h2>

                    @if($historial)
                        <p class="text-sm text-gray-500 mb-2">
                            Última actualización: {{ $historial->updated_at->format('d/m/Y H:i') }}
                        </p>

                        <!-- Resumen colapsable -->
                        <details class="collapse collapse-arrow">
                            <summary class="collapse-title text-sm font-medium text-primary cursor-pointer">
                                Ver detalles completos
                            </summary>
                            <div class="collapse-content">
                                <!-- Anamnesis -->
                                <h3 class="font-semibold mt-4 mb-1">Anamnesis</h3>
                                <ul class="list-disc list-inside text-sm space-y-1">
                                    @foreach($historial->anamnesis as $k => $v)
                                        <li><strong>{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ $v ?? '—' }}</li>
                                    @endforeach
                                </ul>

                                <!-- Antecedentes -->
                                <h3 class="font-semibold mt-4 mb-1">Antecedentes</h3>
                                <ul class="list-disc list-inside text-sm space-y-1">
                                    @foreach($historial->antecedentes as $k => $v)
                                        <li><strong>{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ $v ?? '—' }}</li>
                                    @endforeach
                                </ul>

                                <!-- Observaciones -->
                                @if($historial->observaciones)
                                    <h3 class="font-semibold mt-4 mb-1">Observaciones</h3>
                                    <p class="text-sm">{{ $historial->observaciones }}</p>
                                @endif
                            </div>
                        </details>

                        <!-- Enlace directo al historial completo -->
                        <div class="mt-4">
                            <a href="{{ route('historials.show', $historial) }}" class="btn btn-xs btn-outline btn-primary">
                                Ver historial completo
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500">Este paciente aún no tiene historial registrado.</p>
                        <a href="{{ route('historials.create', ['paciente_id' => $cita->paciente_id]) }}"
                           class="btn btn-sm btn-accent mt-2">
                            Crear historial
                        </a>
                    @endif
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('citas.index') }}" class="btn btn-neutral">Volver al listado</a>
            </div>
        </div>
    </div>
</x-app-layout>