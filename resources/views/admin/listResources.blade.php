@extends('adminlte::page')

@section('title', 'Recursos')

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-list"></i> Listar Recursos
    </h1>
@endsection

@section('content')
<div class="row justify-content-center mt-2">
    <div class="col-md-10">
        <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
            <div class="card-body">

                {{-- Mensajes de éxito/error --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th style="width: 80px;">ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th style="width: 120px;">Cantidad Disponible</th>
                            <th>Creación</th>
                            <th style="width: 180px;">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="text-center">
                        @foreach($resources as $resource)
                            <tr>
                                <td>{{ $resource->id }}</td>
                                <td>{{ $resource->nombreRecurso }}</td>
                                <td>{{ $resource->tipoRecurso }}</td>
                                <td>{{ $resource->cantidad }}</td>
                                <td>{{ $resource->created_at->format('d/m/Y') }}</td>

                                <td style="width: 220px;">
                                   <div class="btn-group" role="group">
                                        {{-- Botón Editar --}}
                                        <a href="{{ route('admin.editResource', $resource->id) }}" 
                                        class="btn btn-sm btn-warning mr-1">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>

                                        {{-- Botón Eliminar --}}
                                        <form action="{{ route('resources.destroy', $resource->id) }}" 
                                            method="POST"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este recurso?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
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
