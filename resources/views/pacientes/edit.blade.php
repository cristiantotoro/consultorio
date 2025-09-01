<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Editar Paciente</h1>

            <form action="{{ route('pacientes.update', $paciente) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Datos personales -->
                <div class="bg-base-100 p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-4">Datos personales</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input-label for="nombres" value="Nombres" />
                        <input id="nombres" name="nombres" type="text" value="{{ old('nombres', $paciente->nombres) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="apellidos" value="Apellidos" />
                        <input id="apellidos" name="apellidos" type="text" value="{{ old('apellidos', $paciente->apellidos) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="ci" value="C.I." />
                        <input id="ci" name="ci" type="text" value="{{ old('ci', $paciente->ci) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="fecha_nacimiento" value="Fecha de nacimiento" />
                        <input id="fecha_nacimiento" name="fecha_nacimiento" type="date"
                               value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento->format('Y-m-d')) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="edad" value="Edad" />
                        <input id="edad" name="edad" type="number" min="0" value="{{ old('edad', $paciente->edad) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="ocupacion" value="Ocupación" />
                        <input id="ocupacion" name="ocupacion" type="text" value="{{ old('ocupacion', $paciente->ocupacion) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="procedencia" value="Procedencia" />
                        <input id="procedencia" name="procedencia" type="text" value="{{ old('procedencia', $paciente->procedencia) }}" required
                               class="input input-bordered w-full" />

                        <div>
                            <x-input-label for="sexo" value="Sexo" />
                            <select id="sexo" name="sexo" required class="select select-bordered w-full">
                                <option value="M" {{ $paciente->sexo == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ $paciente->sexo == 'F' ? 'selected' : '' }}>Femenino</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="estado_civil" value="Estado civil" />
                            <select id="estado_civil" name="estado_civil" required class="select select-bordered w-full">
                                <option value="S" {{ $paciente->estado_civil == 'S' ? 'selected' : '' }}>Soltero/a</option>
                                <option value="C" {{ $paciente->estado_civil == 'C' ? 'selected' : '' }}>Casado/a</option>
                                <option value="D" {{ $paciente->estado_civil == 'D' ? 'selected' : '' }}>Divorciado/a</option>
                            </select>
                        </div>

                        <x-input-label for="celular" value="Celular" />
                        <input id="celular" name="celular" type="text" value="{{ old('celular', $paciente->celular) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="zona" value="Zona" />
                        <input id="zona" name="zona" type="text" value="{{ old('zona', $paciente->zona) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="direccion" value="Dirección" />
                        <input id="direccion" name="direccion" type="text" value="{{ old('direccion', $paciente->direccion) }}" required
                               class="input input-bordered w-full" />

                        <x-input-label for="responsable" value="Responsable / Tutor" />
                        <input id="responsable" name="responsable" type="text" value="{{ old('responsable', $paciente->responsable) }}"
                               class="input input-bordered w-full" />
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-4">
                    <a href="{{ route('pacientes.index') }}" class="btn btn-neutral">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Paciente</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>