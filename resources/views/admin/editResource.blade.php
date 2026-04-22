@extends('adminlte::page')

@section('title', __('menu.Editar Recurso'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('admin/listResources') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Editar Recurso') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Modificar Detalles') }}</h3>
                </div>

                <div class="card-body">
                    {{-- Mensajes de error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> {{ __('menu.Por favor, corrige los errores.') }}
                        </div>
                    @endif

                    {{-- Mensajes de éxito --}}
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.updateResource', $resource->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Nombre del Recurso') }}</label>
                            <input type="text" name="nombreRecurso" class="form-control form-control-lg bg-light border-0" value="{{ old('nombreRecurso', $resource->nombreRecurso) }}" required>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Tipo de Recurso') }}</label>
                                    <select name="tipoRecurso" class="form-control form-control-lg bg-light border-0">
                                        <option value="Aula" {{ old('tipoRecurso', $resource->tipoRecurso) == 'Aula' ? 'selected' : '' }}>{{ __('menu.Aula') }}</option>
                                        <option value="Portatiles" {{ old('tipoRecurso', $resource->tipoRecurso) == 'Portatiles' ? 'selected' : '' }}>{{ __('menu.Portátiles') }}</option>
                                        <option value="RealidadVirtual" {{ old('tipoRecurso', $resource->tipoRecurso) == 'RealidadVirtual' ? 'selected' : '' }}>{{ __('menu.Realidad Virtual') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Cantidad Disponible') }}</label>
                                    <input type="number" name="cantidad" class="form-control form-control-lg bg-light border-0" value="{{ old('cantidad', $resource->cantidad) }}" required min="0">
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end">
                            <a href="{{ url('admin/listResources') }}" class="btn btn-link text-muted mr-3">{{ __('menu.Cancelar') }}</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-2"></i> {{ __('menu.Guardar Cambios') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
