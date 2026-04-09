<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de Movimiento
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="space-y-2">
                    <div><strong>Fecha:</strong> {{ $movimiento->created_at }}</div>
                    <div><strong>Tipo:</strong> {{ strtoupper($movimiento->tipo) }}</div>
                    <div><strong>Producto:</strong> {{ $movimiento->producto?->nombre }}</div>
                    <div><strong>Cantidad:</strong> {{ $movimiento->cantidad }}</div>
                    <div><strong>Stock antes:</strong> {{ $movimiento->stock_antes }}</div>
                    <div><strong>Stock despues:</strong> {{ $movimiento->stock_despues }}</div>
                    <div><strong>Referencia:</strong> {{ ucfirst($movimiento->referencia_tipo) }} #{{ $movimiento->referencia_id }}</div>
                    <div><strong>Usuario:</strong> {{ $movimiento->user?->name }}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('movimientos.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded">Volver</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
