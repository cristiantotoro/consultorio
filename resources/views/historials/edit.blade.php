<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">
                Editar Historial – {{ $historial->paciente->nombres }} {{ $historial->paciente->apellidos }}
            </h1>

            <form action="{{ route('historials.update', $historial) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Paciente (solo lectura) -->
                <input type="hidden" name="paciente_id" value="{{ $historial->paciente_id }}">

                <!-- Anamnesis -->
                <div class="bg-base-100 p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-4">Anamnesis</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($historial->anamnesis as $k => $v)
                            <div>
                                <label class="label">{{ ucfirst(str_replace('_', ' ', $k)) }}</label>
                                <input name="anamnesis[{{ $k }}]" value="{{ $v }}" class="input input-bordered w-full">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Antecedentes -->
                <div class="bg-base-100 p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-4">Antecedentes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($historial->antecedentes as $k => $v)
                            <div>
                                <label class="label">{{ ucfirst(str_replace('_', ' ', $k)) }}</label>
                                <input name="antecedentes[{{ $k }}]" value="{{ $v }}" class="input input-bordered w-full">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Odontograma -->
                <div class="bg-base-100 p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-4">Odontograma</h2>

                    <!-- Superior -->
                    <table class="table table-compact w-full mb-4">
                        <thead>
                            <tr>
                                @foreach (['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'] as $d)
                                    <th class="text-center">{{ $d }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach (['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'] as $d)
                                    <td>
                                        <select name="odontograma[{{ $d }}]" class="select select-bordered select-xs w-full">
                                            @php $val = $historial->odontograma[$d] ?? 'Sano'; @endphp
                                            <option value="Sano" {{ $val == 'Sano' ? 'selected' : '' }}>Sano</option>
                                            <option value="Caries" {{ $val == 'Caries' ? 'selected' : '' }}>Caries</option>
                                            <option value="Obturado" {{ $val == 'Obturado' ? 'selected' : '' }}>Obturado</option>
                                            <option value="Ausente" {{ $val == 'Ausente' ? 'selected' : '' }}>Ausente</option>
                                            <option value="Fractura" {{ $val == 'Fractura' ? 'selected' : '' }}>Fractura</option>
                                            <option value="Necrosis" {{ $val == 'Necrosis' ? 'selected' : '' }}>Necrosis</option>
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>

                    <!-- Inferior -->
                    <table class="table table-compact w-full">
                        <thead>
                            <tr>
                                @foreach (['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'] as $d)
                                    <th class="text-center">{{ $d }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach (['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'] as $d)
                                    <td>
                                        <select name="odontograma[{{ $d }}]" class="select select-bordered select-xs w-full">
                                            @php $val = $historial->odontograma[$d] ?? 'Sano'; @endphp
                                            <option value="Sano" {{ $val == 'Sano' ? 'selected' : '' }}>Sano</option>
                                            <option value="Caries" {{ $val == 'Caries' ? 'selected' : '' }}>Caries</option>
                                            <option value="Obturado" {{ $val == 'Obturado' ? 'selected' : '' }}>Obturado</option>
                                            <option value="Ausente" {{ $val == 'Ausente' ? 'selected' : '' }}>Ausente</option>
                                            <option value="Fractura" {{ $val == 'Fractura' ? 'selected' : '' }}>Fractura</option>
                                            <option value="Necrosis" {{ $val == 'Necrosis' ? 'selected' : '' }}>Necrosis</option>
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Observaciones -->
                <div class="form-control">
                    <label class="label">Observaciones / Tratamiento</label>
                    <textarea name="observaciones" class="textarea textarea-bordered h-24">{{ old('observaciones', $historial->observaciones) }}</textarea>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-4">
                    <a href="{{ route('historials.index') }}" class="btn btn-neutral">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Historial</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>