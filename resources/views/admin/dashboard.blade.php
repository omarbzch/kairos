{{-- resources/views/admin/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection
@section('content_header')
    <h1></h1>
@endsection

@section('content')
    @include('admin.darkmode-toggle')
    <div class="container-fluid px-1">
        <div class="card border-0 shadow-none" style="min-height: calc(100vh - 120px); background: transparent;">
            <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                <img src="{{ asset('imgs/FONDO_ADMIN_KAIROS.png') }}" class="img-fluid w-50 mb-4" alt="Kairos">
                <h1 class="display-4 font-weight-bold mb-2">{{ __('menu.Bienvenido a KAIROS') }}</h1>
                <p class="text-muted lead">{{ __('menu.Panel de Administración') }}</p>
                <div class="mt-4">
                    <a href="{{ url('admin/listUser') }}" class="btn btn-primary mx-2">
                        <i class="fas fa-users mr-2"></i> {{ __('menu.Gestionar Usuarios') }}
                    </a>
                    <a href="{{ url('admin/listResources') }}" class="btn btn-primary mx-2">
                        <i class="fas fa-box mr-2"></i> {{ __('menu.Gestionar Recursos') }}
                    </a>
                    <a href="{{ route('admin.listBookings') }}" class="btn btn-primary mx-2">
                        <i class="fas fa-calendar-alt mr-2"></i> {{ __('menu.Gestionar Reservas') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
