<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-5xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">
                Historial de {{ $historial->paciente->nombres }} {{ $historial->paciente->apellidos }}
            </h1>

            <!-- Datos generales -->
            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body">
                    <h2 class="card-title">Datos del paciente</h2>
                    <p><strong>CI:</strong> {{ $historial->paciente->ci }}</p>
                    <p><strong>Edad:</strong> {{ $historial->paciente->edad }} años</p>
                    <p><strong>Celular:</strong> {{ $historial->paciente->celular }}</p>
                </div>
            </div>

            <!-- Anamnesis -->
            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body">
                    <h2 class="card-title">Anamnesis</h2>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($historial->anamnesis as $k => $v)
                            <li><strong>{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ $v ?? '—' }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Antecedentes -->
            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body">
                    <h2 class="card-title">Antecedentes Dentales</h2>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($historial->antecedentes as $k => $v)
                            <li><strong>{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ $v ?? '—' }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Odontograma -->
            <div class="card bg-base-100 shadow-xl mb-6">
                <div class="card-body">
                    <h2 class="card-title">Odontograma</h2>
                    <table class="table table-compact w-full">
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
                                    <td class="text-center">{{ $historial->odontograma[$d] ?? '—' }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-compact w-full mt-4">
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
                                    <td class="text-center">{{ $historial->odontograma[$d] ?? '—' }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Observaciones -->
            @if($historial->observaciones)
                <div class="card bg-base-100 shadow-xl mb-6">
                    <div class="card-body">
                        <h2 class="card-title">Observaciones / Tratamiento</h2>
                        <p>{{ $historial->observaciones }}</p>
                    </div>
                </div>
            @endif

            <!-- Botones -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('historials.edit', $historial) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('historials.index') }}" class="btn btn-neutral">Volver</a>
            </div>
        </div>
    </div>
</x-app-layout>