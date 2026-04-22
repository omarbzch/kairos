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
                                                {{ $resource->nombreRecurso }} ({{ $resource->tipoRecurso }})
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
                                    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d', strtotime($booking->start))) }}">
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
                                    <input type="time" name="start_time" id="start_time" class="form-control form-control-lg bg-light border-0 @error('start_time') is-invalid @enderror" value="{{ old('start_time', date('H:i', strtotime($booking->start))) }}">
                                    @error('start_time')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small font-weight-bold uppercase">{{ __('menu.Hora de Fin') }}</label>
                                    <input type="time" name="end_time" id="end_time" class="form-control form-control-lg bg-light border-0 @error('end_time') is-invalid @enderror" value="{{ old('end_time', date('H:i', strtotime($booking->end))) }}">
                                    @error('end_time')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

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
