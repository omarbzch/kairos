{{-- resources/views/admin/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1></h1>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="background-color: #5291A0; color: white;">
            <i class="fas fa-check-circle mr-2"></i> <strong>¡Hecho!</strong> {{ session('success') }}
            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="container-fluid px-1">
        <div class="card" style="min-height: calc(100vh - 120px);">
            <div class="card-body shadow-sm d-flex flex-column justify-content-center align-items-center text-center">
                <img src="{{ asset('imgs/FONDO_ADMIN_KAIROS.png') }}" class="img-fluid w-50 mb-4" alt="Kairos">
                <h1 style="color: #174262">Bienvenido al panel de administración de KAIROS</h1>
                <h3 style="color: #5291A0">Sincroniza tus recursos</h3>
            </div>
        </div>
    </div>

@endsection
