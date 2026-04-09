<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - StockApp SENA
        </h2>
    </x-slot>

    @php
        $totalProductos = \App\Models\Producto::count();
        $stockCritico = \App\Models\Producto::stockCritico()->count();
        $totalEntradas = \App\Models\Entrada::count();
        $totalSalidas = \App\Models\Salida::count();
        $ultimosMov = \App\Models\Movimiento::with(['producto', 'user'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-green-50 p-5 rounded border-l-4 border-green-800">
                    <div class="text-2xl font-semibold">{{ $totalProductos }}</div>
                    <div class="text-sm text-gray-700">Productos registrados</div>
                </div>
                <div class="{{ $stockCritico > 0 ? 'bg-red-50 border-red-800' : 'bg-blue-50 border-blue-800' }} p-5 rounded border-l-4">
                    <div class="text-2xl font-semibold">{{ $stockCritico }}</div>
                    <div class="text-sm text-gray-700">Productos en stock critico</div>
                </div>
                <div class="bg-orange-50 p-5 rounded border-l-4 border-orange-700">
                    <div class="text-2xl font-semibold">{{ $totalEntradas }}</div>
                    <div class="text-sm text-gray-700">Entradas registradas</div>
                </div>
                <div class="bg-purple-50 p-5 rounded border-l-4 border-purple-800">
                    <div class="text-2xl font-semibold">{{ $totalSalidas }}</div>
                    <div class="text-sm text-gray-700">Salidas registradas</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Ultimos 5 movimientos</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Hora</th>
                                <th class="py-2">Tipo</th>
                                <th class="py-2">Producto</th>
                                <th class="py-2">Cantidad</th>
                                <th class="py-2">Usuario</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @foreach($ultimosMov as $mov)
                                <tr class="border-t">
                                    <td class="py-2">{{ $mov->created_at->diffForHumans() }}</td>
                                    <td class="py-2">{{ strtoupper($mov->tipo) }}</td>
                                    <td class="py-2">{{ $mov->producto->nombre }}</td>
                                    <td class="py-2">{{ $mov->cantidad }}</td>
                                    <td class="py-2">{{ $mov->user->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
