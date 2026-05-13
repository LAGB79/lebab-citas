<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Servicios Médicos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <a href="{{ route('services.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Añadir Nuevo Servicio</a>
                    </div>

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border-b p-2">ID</th>
                                <th class="border-b p-2">Nombre del Servicio</th>
                                <th class="border-b p-2">Duración (Minutos)</th>
                                <th class="border-b p-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($services as $service)
                            <tr class="hover:bg-gray-50">
                                <td class="border-b p-2">{{ $service->id }}</td>
                                <td class="border-b p-2"><strong>{{ $service->name }}</strong><br><span class="text-sm text-gray-500">{{ $service->description }}</span></td>
                                <td class="border-b p-2">{{ $service->duration_minutes }} min</td>
                                <td class="border-b p-2">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('services.edit', $service) }}" class="text-yellow-600 hover:text-yellow-800 font-bold">Editar</a>
                                        <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold">Eliminar</button>
                                        </form>
                                    </div>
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