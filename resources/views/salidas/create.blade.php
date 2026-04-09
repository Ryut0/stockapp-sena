<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Salida
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if($errors->any())
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded p-3">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('salidas.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Fecha</label>
                        <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Cliente</label>
                        <input type="text" name="cliente_nombre" value="{{ old('cliente_nombre') }}" required class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Documento</label>
                        <input type="text" name="cliente_documento" value="{{ old('cliente_documento') }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Observaciones</label>
                        <textarea name="observaciones" class="border rounded w-full p-2" rows="3">{{ old('observaciones') }}</textarea>
                    </div>

                    <div>
                        <h4 class="text-md font-semibold mb-2">Productos</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm" id="tabla-productos">
                                <thead class="text-left text-gray-600">
                                    <tr>
                                        <th class="py-2">Producto</th>
                                        <th class="py-2">Cantidad</th>
                                        <th class="py-2">Precio Unitario</th>
                                        <th class="py-2"></th>
                                    </tr>
                                </thead>
                                <tbody id="filas-productos"></tbody>
                            </table>
                        </div>
                        <button type="button" onclick="agregarFila()" class="mt-3 px-4 py-2 bg-gray-700 text-white rounded">
                            + Agregar Producto
                        </button>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Guardar Salida</button>
                        <a href="{{ route('salidas.index') }}" class="px-4 py-2 bg-red-600 text-white rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const productos = @json($productos);
        let contador = 0;

        function agregarFila() {
            const i = contador++;
            const opciones = productos.map(p =>
                `<option value="${p.id}">${p.nombre} (${p.referencia}) - Stock: ${p.stock_actual}</option>`
            ).join('');

            const fila = `
                <tr id="fila-${i}" class="border-t">
                    <td class="py-2">
                        <select name="productos[${i}][id]" required class="border rounded p-2 w-full">
                            <option value="">-- Seleccione --</option>
                            ${opciones}
                        </select>
                    </td>
                    <td class="py-2">
                        <input type="number" name="productos[${i}][cantidad]" min="1" value="1" required class="border rounded p-2 w-24">
                    </td>
                    <td class="py-2">
                        <input type="number" name="productos[${i}][precio]" min="0" step="0.01" required class="border rounded p-2 w-28">
                    </td>
                    <td class="py-2">
                        <button type="button" onclick="document.getElementById('fila-${i}').remove()" class="px-2 py-1 bg-red-600 text-white rounded">
                            x
                        </button>
                    </td>
                </tr>`;
            document.getElementById('filas-productos').insertAdjacentHTML('beforeend', fila);
        }

        agregarFila();
    </script>
</x-app-layout>
