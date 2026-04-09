<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Salidas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded p-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Listado de salidas</h3>
                    <a href="{{ route('salidas.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                        Nueva salida
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Fecha</th>
                                <th class="py-2">Cliente</th>
                                <th class="py-2">Total</th>
                                <th class="py-2">Usuario</th>
                                <th class="py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @forelse($salidas as $salida)
                                <tr class="border-t">
                                    <td class="py-2">{{ $salida->fecha }}</td>
                                    <td class="py-2">{{ $salida->cliente_nombre }}</td>
                                    <td class="py-2">{{ $salida->total }}</td>
                                    <td class="py-2">{{ $salida->user?->name }}</td>
                                    <td class="py-2">
                                        <a href="{{ route('salidas.show', $salida) }}" class="px-3 py-1 bg-gray-700 text-white rounded">Ver</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="py-2" colspan="5">No hay salidas registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
