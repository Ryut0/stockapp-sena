<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de Salida
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <div><strong>Cliente:</strong> {{ $salida->cliente_nombre }}</div>
                    <div><strong>Documento:</strong> {{ $salida->cliente_documento }}</div>
                    <div><strong>Fecha:</strong> {{ $salida->fecha }}</div>
                    <div><strong>Total:</strong> {{ $salida->total }}</div>
                    <div><strong>Usuario:</strong> {{ $salida->user?->name }}</div>
                </div>

                <h3 class="text-lg font-semibold mb-2">Productos</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Producto</th>
                                <th class="py-2">Cantidad</th>
                                <th class="py-2">Precio Unitario</th>
                                <th class="py-2">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @foreach($salida->productos as $prod)
                                <tr class="border-t">
                                    <td class="py-2">{{ $prod->nombre }}</td>
                                    <td class="py-2">{{ $prod->pivot->cantidad }}</td>
                                    <td class="py-2">{{ $prod->pivot->precio_unitario }}</td>
                                    <td class="py-2">{{ $prod->pivot->cantidad * $prod->pivot->precio_unitario }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('salidas.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded">Volver</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
