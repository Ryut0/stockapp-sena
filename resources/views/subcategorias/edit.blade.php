<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Subcategoria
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

                <form method="POST" action="{{ route('subcategorias.update', $subcategoria) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $subcategoria->nombre) }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Categoria</label>
                        <select name="categoria_id" class="border rounded w-full p-2" required>
                            <option value="">-- Seleccione --</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ old('categoria_id', $subcategoria->categoria_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Descripcion</label>
                        <textarea name="descripcion" class="border rounded w-full p-2" rows="3">{{ old('descripcion', $subcategoria->descripcion) }}</textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
                        <a href="{{ route('subcategorias.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
