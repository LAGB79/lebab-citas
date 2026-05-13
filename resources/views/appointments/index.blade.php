<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Agenda de Citas Médicas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-100">
                                <th class="border-b p-2">Folio</th>
                                <th class="border-b p-2">Paciente</th>
                                <th class="border-b p-2">Servicio Solicitado</th>
                                <th class="border-b p-2">Fecha y Hora</th>
                                <th class="border-b p-2">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                            <tr class="hover:bg-gray-50">
                                <td class="border-b p-2">#{{ $appointment->id }}</td>
                                <td class="border-b p-2 font-bold">{{ $appointment->user->name }}</td>
                                <td class="border-b p-2 text-blue-600">{{ $appointment->service->name }}</td>
                                <td class="border-b p-2">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y h:i A') }}</td>
                                <td class="border-b p-2">
                                    <span class="px-2 py-1 bg-green-200 text-green-800 rounded text-xs">{{ strtoupper($appointment->status) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>