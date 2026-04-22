@extends('adminlte::page')

@section('title', __('menu.Alta de Recursos'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('admin/listResources') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Nuevo Recurso') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Detalles del Recurso') }}</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> 
                            <div>
                                <strong>{{ __('menu.Por favor, corrige los errores:') }}</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('admin.storeResources') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>{{ __('menu.Nombre del Recurso') }}</label>
                            <input type="text" name="nombreRecurso" class="form-control" value="{{ old('nombreRecurso') }}" required placeholder="{{ __('menu.Ej: Aula de Informática 1') }}">
                            @error('nombreRecurso')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Tipo de Recurso') }}</label>
                                    <select name="tipoRecurso" class="form-control">
                                        <option value="Aula" {{ old('tipoRecurso') == 'Aula' ? 'selected' : '' }}>{{ __('menu.Aula') }}</option>
                                        <option value="Portatiles" {{ old('tipoRecurso') == 'Portatiles' ? 'selected' : '' }}>{{ __('menu.Portátiles') }}</option>
                                        <option value="RealidadVirtual" {{ old('tipoRecurso') == 'RealidadVirtual' ? 'selected' : '' }}>{{ __('menu.Realidad Virtual') }}</option>
                                    </select>
                                    @error('tipoRecurso')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('menu.Cantidad Disponible') }}</label>
                                    <input type="number" name="cantidad" class="form-control" value="{{ old('cantidad') }}" required min="1">
                                    @error('cantidad')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end gap-3">
                            <a href="{{ url('admin/listResources') }}" class="btn btn-secondary px-4 mr-2">{{ __('menu.Cancelar') }}</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-2"></i> {{ __('menu.Crear Recurso') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
