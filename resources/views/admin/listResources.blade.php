@extends('adminlte::page')

@section('title', 'Recursos')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="m-0 text-dark">
            <i class="fas fa-box mr-2 text-primary"></i> Recursos
        </h1>
        <a href="{{ url('admin/altaResources') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Nuevo Recurso
        </a>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-12">
            {{-- Mensajes de Éxito --}}
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Mensajes de Error --}}
            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                </div>
            @endif

            <div class="card card-outline card-primary">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">Recurso</th>
                                    <th>Tipo</th>
                                    <th>Cantidad</th>
                                    <th>Fecha Creación</th>
                                    <th class="text-right pr-4">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resources as $resource)
                                    <tr>
                                        <td class="pl-4 align-middle">
                                            <div class="font-weight-bold text-dark">{{ $resource->nombreRecurso }}</div>
                                            <small class="text-muted">ID: #{{ $resource->id }}</small>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-secondary">{{ $resource->tipoRecurso }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-info">{{ $resource->cantidad }} unidades</span>
                                        </td>
                                        <td class="align-middle text-muted">
                                            {{ $resource->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="text-right pr-4 align-middle">
                                            <a href="{{ route('admin.editResource', $resource) }}" class="btn btn-sm btn-warning mr-1" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('resources.destroy', $resource) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Deseas eliminar este recurso?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
