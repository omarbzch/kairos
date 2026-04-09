@extends('adminlte::page')

@section('title', 'Editar Recurso')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-edit"></i> Editar Recurso
    </h1>
@endsection

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-box"></i> Datos del Recurso
                </h3>
            </div>

            <div class="card-body">

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong>Ups!</strong> Revisa los campos.
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Éxito --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action={{ route('admin.updateResource', $resource->id) }} method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nombre --}}
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Nombre</label>
                        <input type="text" name="nombreRecurso" class="form-control" 
                               value="{{ old('nombreRecurso', $resource->nombreRecurso) }}" required>
                    </div>

                    {{-- Tipo --}}
                    <div class="form-group">
                        <label><i class="fas fa-layer-group"></i> Tipo</label>
                        <select name="tipoRecurso" class="form-control" required>
                            <option value="Aula" {{ old('tipoRecurso', $resource->tipoRecurso) == 'Aula' ? 'selected' : '' }}>Aula</option>
                            <option value="Portatiles" {{ old('tipoRecurso', $resource->tipoRecurso) == 'Portatiles' ? 'selected' : '' }}>Portatiles</option>
                            <option value="RealidadVirtual" {{ old('tipoRecurso', $resource->tipoRecurso) == 'RealidadVirtual' ? 'selected' : '' }}>Realidad Virtual</option>
                        </select>
                    </div>

                    {{-- Cantidad --}}
                    <div class="form-group">
                        <label><i class="fas fa-sort-numeric-up"></i> Cantidad Disponible</label>
                        <input type="number" name="cantidad" class="form-control" 
                               value="{{ old('cantidad', $resource->cantidad) }}" min="0" required>
                    </div>

                    <div class="text-right mt-4">
                        <a class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
