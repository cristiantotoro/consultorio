<x-app-layout>
    <div class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Nuevo Historial Clínico</h1>

            <form action="{{ route('historials.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Selección de paciente -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Paciente</span>
                    </label>
                    <select name="paciente_id" class="select select-bordered w-full">
                        <option disabled selected>Seleccione un paciente</option>
                        @foreach($pacientes as $p)
                            <option value="{{ $p->id }}">{{ $p->nombres }} {{ $p->apellidos }}</option>
                        @endforeach
                    </select>
                </div>

<!-- Anamnesis -->
<div class="bg-base-100 p-6 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">Anamnesis</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input name="anamnesis[susceptibilidad_caries]" value=""  class="input input-bordered w-full" placeholder="Susceptibilidad caries">
        <input name="anamnesis[motivo_consulta]"         value=""   class="input input-bordered w-full" placeholder="Motivo">
        <input name="anamnesis[desde_cuando]"            value=""   class="input input-bordered w-full" placeholder="Desde cuando">
        <input name="anamnesis[tratamiento_medico]"      value=""  class="input input-bordered w-full" placeholder="Tratamiento medico">
        <input name="anamnesis[medicamentos]"            value=""   class="input input-bordered w-full" placeholder="Medicamentos">
        <input name="anamnesis[alergias]"                value=""   class="input input-bordered w-full" placeholder="Alergias">
        <input name="anamnesis[diabetes]"                value=""  class="input input-bordered w-full" placeholder="Diabetes">
        <input name="anamnesis[embarazo]"                value="No"  class="input input-bordered w-full" placeholder="Embarazo">
    </div>
</div>

               <!-- Antecedentes -->
<div class="bg-base-100 p-6 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">Antecedentes Dentales</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-text-input name="antecedentes[cepillado]"  label="Cepillados al día" type="number" placeholder="Cepillados al día" />
        <x-text-input name="antecedentes[protesis]"   label="¿Usa prótesis?"  placeholder="¿Usa prótesis?" />
        <x-text-input name="antecedentes[fuma]"       label="¿Fuma?"          placeholder="¿Fuma?" />
        <x-text-input name="antecedentes[dolor]"      label="¿Dolor dental?"  placeholder="¿Dolor dental?" />
    </div>
</div>

                <!-- Odontograma -->
                <div class="bg-base-100 p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-4">Odontograma</h2>

                    <!-- Arcada Superior -->
                    <table class="table table-compact w-full mb-4">
                        <thead>
                            <tr>
                                @foreach (['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'] as $diente)
                                    <th class="text-center">{{ $diente }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach (['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'] as $diente)
                                    <td>
                                        <select name="odontograma[{{ $diente }}]" class="select select-bordered select-xs w-full">
                                            <option value="Sano">Sano</option>
                                            <option value="Caries">Caries</option>
                                            <option value="Obturado">Obturado</option>
                                            <option value="Ausente">Ausente</option>
                                            <option value="Fractura">Fractura</option>
                                            <option value="Necrosis">Necrosis</option>
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>

                    <!-- Arcada Inferior -->
                    <table class="table table-compact w-full">
                        <thead>
                            <tr>
                                @foreach (['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'] as $diente)
                                    <th class="text-center">{{ $diente }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach (['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'] as $diente)
                                    <td>
                                        <select name="odontograma[{{ $diente }}]" class="select select-bordered select-xs w-full">
                                            <option value="Sano">Sano</option>
                                            <option value="Caries">Caries</option>
                                            <option value="Obturado">Obturado</option>
                                            <option value="Ausente">Ausente</option>
                                            <option value="Fractura">Fractura</option>
                                            <option value="Necrosis">Necrosis</option>
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Observaciones -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Observaciones / Tratamiento</span>
                    </label>
                    <textarea name="observaciones" class="textarea textarea-bordered h-24" placeholder="Notas adicionales..."></textarea>
                </div>

                <!-- Botón -->
                <div class="text-right">
                    <button type="submit" class="btn btn-primary">Guardar Historial</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>