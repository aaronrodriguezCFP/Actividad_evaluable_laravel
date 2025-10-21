@extends('layouts.app')

@section('title', 'Listado de productos')

@section('content')
  <div class="p-4 app-card">
    <h2 class="h4 text-center mb-4">Listado</h2>

    @if($productos->isEmpty())
      <div class="alert alert-secondary">No hay productos.</div>
    @else
      <ul class="list-group">
        @foreach($productos as $p)
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <a class="fw-semibold" href="{{ route('productos.show', $p->id) }}">{{ $p->nombre }}</a>
            <span class="text-muted">{{ number_format($p->precio, 2) }} € · stock: {{ $p->stock }}</span>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
@endsection
