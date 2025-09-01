<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Editar Cita</h1>

            <form action="{{ route('citas.update', $cita) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Paciente -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Paciente</span>
                    </label>
                    <select name="paciente_id" class="select select-bordered w-full" required>
                        @foreach($pacientes as $p)
                            <option value="{{ $p->id }}" {{ $p->id == $cita->paciente_id ? 'selected' : '' }}>
                                {{ $p->nombres }} {{ $p->apellidos }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Fecha y hora -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Fecha y hora</span>
                    </label>
                    <input type="datetime-local"
                           name="fecha_hora"
                           value="{{ old('fecha_hora', $cita->fecha_hora->format('Y-m-d\TH:i')) }}"
                           class="input input-bordered w-full"
                           required>
                </div>

                <!-- Motivo -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Motivo</span>
                    </label>
                    <input type="text"
                           name="motivo"
                           value="{{ old('motivo', $cita->motivo) }}"
                           class="input input-bordered w-full"
                           required>
                </div>

                <!-- Estado -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Estado</span>
                    </label>
                    <select name="estado" class="select select-bordered w-full">
                        <option value="Pendiente"   {{ $cita->estado == 'Pendiente'   ? 'selected' : '' }}>Pendiente</option>
                        <option value="Completada"  {{ $cita->estado == 'Completada'  ? 'selected' : '' }}>Completada</option>
                        <option value="Cancelada"   {{ $cita->estado == 'Cancelada'   ? 'selected' : '' }}>Cancelada</option>
                    </select>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-4">
                    <a href="{{ route('citas.index') }}" class="btn btn-neutral">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Cita</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>