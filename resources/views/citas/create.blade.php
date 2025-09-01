<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Nueva Cita</h1>

            <form action="{{ route('citas.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Paciente -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Paciente</span>
                    </label>
                    <select name="paciente_id" class="select select-bordered w-full" required>
                        <option disabled selected>Seleccione un paciente</option>
                        @foreach($pacientes as $p)
                            <option value="{{ $p->id }}">{{ $p->nombres }} {{ $p->apellidos }}</option>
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
                           placeholder="Ej. Chequeo de rutina"
                           class="input input-bordered w-full"
                           required>
                </div>

                <!-- Estado -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Estado</span>
                    </label>
                    <select name="estado" class="select select-bordered w-full">
                        <option value="Pendiente" selected>Pendiente</option>
                        <option value="Completada">Completada</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>

                <!-- Botón -->
                <div class="text-right">
                    <a href="{{ route('citas.index') }}" class="btn btn-neutral mr-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cita</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>