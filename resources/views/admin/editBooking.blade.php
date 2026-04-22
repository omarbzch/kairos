@extends('adminlte::page')

@section('title', __('menu.Editar Reserva'))

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('assets/css/panelAdmin.css') }}">
@endsection

@section('content_header')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.listBookings') }}" class="btn btn-link text-muted mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="m-0 text-dark">{{ __('menu.Editar Reserva') }}</h1>
    </div>
@endsection

@section('content')
    @include('admin.darkmode-toggle')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ __('menu.Detalles de la Reserva') }}</h3>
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

                    <form action="{{ route('admin.updateBooking', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-4">
                            <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Título') }}</label>
                            <input type="text" name="title" id="title" class="form-control form-control-lg bg-light border-0 @error('title') is-invalid @enderror" value="{{ old('title', $booking->title) }}" placeholder="{{ __('menu.Título') }}">
                            @error('title')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Usuario') }}</label>
                                    <select name="user_id" id="user_id" class="form-control form-control-lg bg-light border-0 @error('user_id') is-invalid @enderror">
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} {{ $user->surname }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Recurso') }}</label>
                                    <select name="resource_id" id="resource_id" class="form-control form-control-lg bg-light border-0 @error('resource_id') is-invalid @enderror">
                                        @foreach($resources as $resource)
                                            <option value="{{ $resource->id }}" {{ old('resource_id', $booking->resource_id) == $resource->id ? 'selected' : '' }}>
                                                {{ $resource->nombreRecurso }} ({{ __('menu.' . $resource->tipoRecurso) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('resource_id')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Fecha') }}</label>
                                    <input type="date" name="date" id="date" class="form-control form-control-lg bg-light border-0 @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d', strtotime($booking->start))) }}">
                                    @error('date')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Cantidad') }}</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control form-control-lg bg-light border-0 @error('quantity') is-invalid @enderror" value="{{ old('quantity', $booking->quantity) }}" min="1">
                                    @error('quantity')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Hora de Inicio') }}</label>
                                    <div class="d-flex align-items-center bg-light rounded px-2">
                                        @php 
                                            $currentStartHour = old('start_hour', date('H', strtotime($booking->start)));
                                            if ($currentStartHour < 8) $currentStartHour = '08';
                                            if ($currentStartHour > 21) $currentStartHour = '21';
                                            $currentStartMinute = old('start_minute', date('i', strtotime($booking->start)));
                                        @endphp
                                        <select name="start_hour" id="start_hour" class="form-control form-control-lg bg-transparent border-0 font-weight-bold">
                                            @for ($h = 8; $h <= 21; $h++)
                                                <option value="{{ sprintf('%02d', $h) }}" {{ $currentStartHour == sprintf('%02d', $h) ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}h</option>
                                            @endfor
                                        </select>
                                        <span class="text-muted font-weight-bold mx-1">:</span>
                                        <select name="start_minute" id="start_minute" class="form-control form-control-lg bg-transparent border-0 font-weight-bold">
                                            @for ($m = 0; $m < 60; $m++)
                                                <option value="{{ sprintf('%02d', $m) }}" {{ $currentStartMinute == sprintf('%02d', $m) ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}m</option>
                                            @endfor
                                        </select>
                                    </div>
                                    @error('start_time')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Hora de Fin') }}</label>
                                    <div class="d-flex align-items-center bg-light rounded px-2">
                                        @php 
                                            $currentEndHour = old('end_hour', date('H', strtotime($booking->end)));
                                            if ($currentEndHour < 8) $currentEndHour = '08';
                                            if ($currentEndHour > 21) $currentEndHour = '21';
                                            $currentEndMinute = old('end_minute', date('i', strtotime($booking->end)));
                                        @endphp
                                        <select name="end_hour" id="end_hour" class="form-control form-control-lg bg-transparent border-0 font-weight-bold">
                                            @for ($h = 8; $h <= 21; $h++)
                                                <option value="{{ sprintf('%02d', $h) }}" {{ $currentEndHour == sprintf('%02d', $h) ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}h</option>
                                            @endfor
                                        </select>
                                        <span class="text-muted font-weight-bold mx-1">:</span>
                                        <select name="end_minute" id="end_minute" class="form-control form-control-lg bg-transparent border-0 font-weight-bold">
                                            @for ($m = 0; $m < 60; $m++)
                                                <option value="{{ sprintf('%02d', $m) }}" {{ $currentEndMinute == sprintf('%02d', $m) ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}m</option>
                                            @endfor
                                        </select>
                                    </div>
                                    @error('end_time')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="start_time" id="start_time">
                        <input type="hidden" name="end_time" id="end_time">

                        <div class="mt-5 d-flex justify-content-end">
                            <a href="{{ route('admin.listBookings') }}" class="btn btn-link text-muted mr-3">{{ __('menu.Cancelar') }}</a>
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

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Lógica para combinar horas y minutos
            const form = document.querySelector('form');
            const startHour = document.getElementById('start_hour');
            const startMinute = document.getElementById('start_minute');
            const endHour = document.getElementById('end_hour');
            const endMinute = document.getElementById('end_minute');
            const startTimeInput = document.getElementById('start_time');
            const endTimeInput = document.getElementById('end_time');

            function updateTimes() {
                startTimeInput.value = `${startHour.value}:${startMinute.value}`;
                endTimeInput.value = `${endHour.value}:${endMinute.value}`;
            }

            form.addEventListener('submit', updateTimes);
            updateTimes(); // Inicializar valores
        });
    </script>
@endsection
