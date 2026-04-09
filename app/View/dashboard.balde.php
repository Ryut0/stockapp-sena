@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h2>Dashboard — StockApp SENA</h2>

@php
    $totalProductos  = \App\Models\Producto::count();
    $stockCritico    = \App\Models\Producto::stockCritico()->count();
    $totalEntradas   = \App\Models\Entrada::count();
    $totalSalidas    = \App\Models\Salida::count();
    $ultimosMov      = \App\Models\Movimiento::with(['producto','user'])
                            ->orderByDesc('created_at')->take(5)->get();
@endphp

<div style='display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px'>
    <div style='background:#E8F5E9; padding:20px; border-radius:8px; border-left:4px solid #1B5E20'>
        <h3 style='margin:0'>{{ $totalProductos }}</h3>
        <p style='margin:0'>Productos registrados</p>
    </div>
    <div style='background:{{ $stockCritico>0?"#FFEBEE":"#E3F2FD" }}; padding:20px;
         border-radius:8px; border-left:4px solid {{ $stockCritico>0?"#B71C1C":"#0D47A1" }}'>
        <h3 style='margin:0'>{{ $stockCritico }}</h3>
        <p style='margin:0'>Productos en stock crítico</p>
    </div>
    <div style='background:#FFF3E0; padding:20px; border-radius:8px; border-left:4px solid #E65100'>
        <h3 style='margin:0'>{{ $totalEntradas }}</h3>
        <p style='margin:0'>Entradas registradas</p>
    </div>
    <div style='background:#F3E5F5; padding:20px; border-radius:8px; border-left:4px solid #4A148C'>
        <h3 style='margin:0'>{{ $totalSalidas }}</h3>
        <p style='margin:0'>Salidas registradas</p>
    </div>
</div>

<h3>Últimos 5 movimientos</h3>
<table>
    <thead><tr><th>Hora</th><th>Tipo</th><th>Producto</th><th>Cantidad</th><th>Usuario</th></tr></thead>
    <tbody>
    @foreach($ultimosMov as $mov)
        <tr>
            <td>{{ $mov->created_at->diffForHumans() }}</td>
            <td>{{ strtoupper($mov->tipo) }}</td>
            <td>{{ $mov->producto->nombre }}</td>
            <td>{{ $mov->cantidad }}</td>
            <td>{{ $mov->user->name }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection

