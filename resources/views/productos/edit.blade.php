<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Producto
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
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

                <form method="POST" action="{{ route('productos.update', $producto) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Referencia</label>
                        <input type="text" name="referencia" value="{{ old('referencia', $producto->referencia) }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Subcategoria</label>
                        <select name="subcategoria_id" class="border rounded w-full p-2" required>
                            <option value="">-- Seleccione --</option>
                            @foreach($subcategorias as $sub)
                                <option value="{{ $sub->id }}" {{ old('subcategoria_id', $producto->subcategoria_id) == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->nombre }} ({{ $sub->categoria?->nombre }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Stock minimo</label>
                        <input type="number" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}" min="0" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Precio compra</label>
                        <input type="number" name="precio_compra" value="{{ old('precio_compra', $producto->precio_compra) }}" min="0" step="0.01" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Precio venta</label>
                        <input type="number" name="precio_venta" value="{{ old('precio_venta', $producto->precio_venta) }}" min="0" step="0.01" class="border rounded w-full p-2" required>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
                        <a href="{{ route('productos.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
