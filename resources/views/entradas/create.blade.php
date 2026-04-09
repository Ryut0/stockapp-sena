<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Entrada
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Registrar Entrada de Mercancia</h3>

                <form action="{{ route('entradas.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Proveedor</label>
                        <select name="proveedor_id" required class="border rounded w-full p-2">
                            <option value="">-- Seleccione --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Fecha</label>
                        <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Observaciones</label>
                        <textarea name="observaciones" class="border rounded w-full p-2" rows="3"></textarea>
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
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Guardar Entrada</button>
                        <a href="{{ route('entradas.index') }}" class="px-4 py-2 bg-red-600 text-white rounded">Cancelar</a>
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
