@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
  <div class="p-4 app-card">
    <h2 class="h4 mb-3">{{ $producto->nombre }}</h2>

    <dl class="row mb-4">
      <dt class="col-sm-2 text-muted">Precio</dt>
      <dd class="col-sm-10">{{ number_format($producto->precio, 2) }} €</dd>

      <dt class="col-sm-2 text-muted">Stock</dt>
      <dd class="col-sm-10">{{ $producto->stock }}</dd>

      <dt class="col-sm-2 text-muted">Descripción</dt>
      <dd class="col-sm-10">
        @if($producto->descripcion) {{ $producto->descripcion }} @else <em>Sin descripción.</em> @endif
      </dd>
    </dl>

    <a href="{{ route('productos.index') }}" class="btn btn-primary">← Volver</a>
  </div>
@endsection
