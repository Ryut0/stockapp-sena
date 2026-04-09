<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Proveedores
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
                @if(session('error'))
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded p-3">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Listado de proveedores</h3>
                    <a href="{{ route('proveedores.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                        Nuevo proveedor
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Nombre</th>
                                <th class="py-2">NIT</th>
                                <th class="py-2">Telefono</th>
                                <th class="py-2">Ciudad</th>
                                <th class="py-2">Email</th>
                                <th class="py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @forelse($proveedores as $prov)
                                <tr class="border-t">
                                    <td class="py-2">{{ $prov->nombre }}</td>
                                    <td class="py-2">{{ $prov->nit }}</td>
                                    <td class="py-2">{{ $prov->telefono }}</td>
                                    <td class="py-2">{{ $prov->ciudad }}</td>
                                    <td class="py-2">{{ $prov->email }}</td>
                                    <td class="py-2 flex gap-2">
                                        <a href="{{ route('proveedores.edit', $prov) }}" class="px-3 py-1 bg-amber-500 text-white rounded">Editar</a>
                                        <form method="POST" action="{{ route('proveedores.destroy', $prov) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded"
                                                onclick="return confirm('Eliminar proveedor?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="py-2" colspan="6">No hay proveedores registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
