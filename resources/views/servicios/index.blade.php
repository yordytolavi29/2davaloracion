@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Lista de Servicios</h2>
        <a href="{{ route('servicios.create') }}" class="btn btn-dark">
            + Nuevo Servicio
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Servicio</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Registrado por</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($servicios as $servicio)
                    <tr>
                        <td>
                            <strong>{{ $servicio->nombre }}</strong>
                            @if($servicio->descripcion)
                                <br><small class="text-muted">{{ Str::limit($servicio->descripcion, 50) }}</small>
                            @endif
                        </td>
                        <td>${{ number_format($servicio->precio, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $servicio->estado === 'activo' ? 'success' : 'danger' }}">
                                {{ ucfirst($servicio->estado) }}
                            </span>
                        </td>
                        <td>{{ $servicio->user->name }}</td>
                        <td>
                            <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('servicios.destroy', $servicio) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('¿Eliminar este servicio?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <em>No hay servicios registrados</em>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection