@extends('adminlte::page')

@section('title', __('menu.Alta de Usuario'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('admin/listUser') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Nuevo Usuario') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Información Personal') }}</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> {{ __('menu.Por favor, corrige los errores:') }}
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Nombre') }}</label>
                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0" value="{{ old('name') }}" required placeholder="{{ __('menu.Ej: Juan') }}">
                                    @error('name')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Apellidos') }}</label>
                                    <input type="text" name="surname" class="form-control form-control-lg bg-light border-0" value="{{ old('surname') }}" required placeholder="{{ __('menu.Ej: Pérez García') }}">
                                    @error('surname')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Correo Electrónico') }}</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0" value="{{ old('email') }}" required placeholder="{{ __('menu.usuario@ejemplo.com') }}">
                            @error('email')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Departamento') }}</label>
                                    <select name="department" class="form-control form-control-lg bg-light border-0">
                                        <option value="DSW" {{ old('department') == 'DSW' ? 'selected' : '' }}>{{ __('menu.DSW') }}</option>
                                        <option value="DEW" {{ old('department') == 'DEW' ? 'selected' : '' }}>{{ __('menu.DEW') }}</option>
                                    </select>
                                    @error('department')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Rol de Usuario') }}</label>
                                    <select name="role" class="form-control form-control-lg bg-light border-0">
                                        <option value="usuario" {{ old('role') == 'usuario' ? 'selected' : '' }}>{{ __('menu.Usuario Estándar') }}</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>{{ __('menu.Administrador') }}</option>
                                    </select>
                                    @error('role')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-end">
                            <a href="{{ url('admin/listUser') }}" class="btn btn-link text-muted mr-3">{{ __('menu.Cancelar') }}</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save mr-2"></i> {{ __('menu.Crear Usuario') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
