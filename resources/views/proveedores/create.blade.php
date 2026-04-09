<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo Proveedor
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

                <form method="POST" action="{{ route('proveedores.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">NIT</label>
                        <input type="text" name="nit" value="{{ old('nit') }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Telefono</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Ciudad</label>
                        <input type="text" name="ciudad" value="{{ old('ciudad') }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="border rounded w-full p-2">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
                        <a href="{{ route('proveedores.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
