@extends('adminlte::page')

@section('title', 'Alta de Recursos')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <h1 class="text-center mt-5" style="color:#174262;">
        <i class="fas fa-plus-circle"></i> Alta de Recursos
    </h1>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card card-outline card-primary shadow-sm" style="border-top:10px solid #174262;">
            <div class="card-body">

                {{-- Éxito --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.storeResources') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="font-weight-normal"><i class="fas fa-file-alt"></i> Nombre</label>
                        <input type="text" name="nombreRecurso" class="form-control" value="{{ old('nombreRecurso') }}" required>
                        @error('nombreRecurso')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="font-weight-normal"><i class="fas fa-list"></i> Tipo</label>
                        <select name="tipoRecurso" class="form-control" required>
                            <option value="Aula" @selected(old('tipoRecurso')==='Aula')>Aula</option>
                            <option value="Portatiles" @selected(old('tipoRecurso')==='Portatiles')>Portátiles</option>
                            <option value="RealidadVirtual" @selected(old('tipoRecurso')==='RealidadVirtual')>Realidad Virtual</option>
                        </select>
                        @error('tipoRecurso')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="font-weight-normal"><i class="fas fa-sort-numeric-up"></i> Cantidad disponible</label>
                        <input type="number" name="cantidad" class="form-control" value="{{ old('cantidad') }}" required>
                        @error('cantidad')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <hr>

                    <div class="text-right">
                        <button type="submit" class="btn btn-outline-primary"><i class="fas fa-save"></i> Dar de Alta</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Cancelar</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
