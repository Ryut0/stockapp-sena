<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Auditoria de Movimientos
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Auditoria de Movimientos de Inventario</h3>

                <form method="GET" action="{{ route('movimientos.index') }}" class="flex flex-wrap gap-3 mb-6">
                    <select name="tipo" class="border rounded p-2">
                        <option value="">Todos los tipos</option>
                        <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entradas</option>
                        <option value="salida" {{ request('tipo') == 'salida' ? 'selected' : '' }}>Salidas</option>
                    </select>
                    <select name="producto_id" class="border rounded p-2">
                        <option value="">Todos los productos</option>
                        @foreach($productos as $prod)
                            <option value="{{ $prod->id }}" {{ request('producto_id') == $prod->id ? 'selected' : '' }}>
                                {{ $prod->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <input type="date" name="desde" value="{{ request('desde') }}" class="border rounded p-2">
                    <input type="date" name="hasta" value="{{ request('hasta') }}" class="border rounded p-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filtrar</button>
                    <a href="{{ route('movimientos.index') }}" class="px-4 py-2 bg-amber-500 text-white rounded">Limpiar</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Fecha y Hora</th>
                                <th class="py-2">Tipo</th>
                                <th class="py-2">Producto</th>
                                <th class="py-2">Cantidad</th>
                                <th class="py-2">Stock Antes</th>
                                <th class="py-2">Stock Despues</th>
                                <th class="py-2">Referencia</th>
                                <th class="py-2">Usuario</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @forelse($movimientos as $mov)
                                <tr class="border-t {{ $mov->tipo == 'entrada' ? 'bg-green-50' : 'bg-red-50' }}">
                                    <td class="py-2">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-2"><strong>{{ strtoupper($mov->tipo) }}</strong></td>
                                    <td class="py-2">{{ $mov->producto->nombre }}</td>
                                    <td class="py-2">{{ $mov->tipo === 'entrada' ? '+' : '-' }}{{ $mov->cantidad }}</td>
                                    <td class="py-2">{{ $mov->stock_antes }}</td>
                                    <td class="py-2 font-semibold">{{ $mov->stock_despues }}</td>
                                    <td class="py-2">{{ ucfirst($mov->referencia_tipo) }} #{{ $mov->referencia_id }}</td>
                                    <td class="py-2">{{ $mov->user->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-2" colspan="8">No hay movimientos con los filtros aplicados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $movimientos->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
