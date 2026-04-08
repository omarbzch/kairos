@extends('adminlte::page')

@section('title', 'Recursos')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-list"></i> Listar Recursos
    </h1>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- Mensajes de Éxito --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Mensajes de Error --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
                <div class="card-body">

                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width: 80px;">ID</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th style="width: 120px;">Cantidad Disponible</th>
                                <th>Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="text-center">
                            @foreach ($resources as $resource)
                                <tr>
                                    <td>{{ $resource->id }}</td>
                                    <td>{{ $resource->nombreRecurso }}</td>
                                    <td>{{ $resource->tipoRecurso }}</td>
                                    <td>{{ $resource->cantidad }}</td>
                                    <td>{{ $resource->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.editResource', $resource) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('resources.destroy', $resource) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Deseas eliminar este recurso?')">
                                                <i class="fas fa-trash"></i> Eliminar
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
@endsection