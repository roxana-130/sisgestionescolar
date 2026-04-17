@extends('adminlte::page')

@section('title', 'Configuración') {{-- Corregido: title --}}

@section('content_header')
    <h1><b>Datos del sistema</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Bienvenido a la sección de configuración del sistema</h3>
                </div>
                <div class="card-body">
                    {{-- Corregido: multipart --}}
                    <form action="{{url('/admin/configuracion/create')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Logo de la institución</label> <b> (*)</b>
                                    <input type="file" class="form-control" name="logo" 
                                        onchange="mostrarImagen(event)" accept="image/*" {{ !isset($configuracion->logo) ? 'required' : '' }}>
                                    <br>
                                    <center>
                                        {{-- Corregido: variable sin tilde y paréntesis --}}
                                        <img id="preview" src="{{ asset($configuracion->logo ?? 'default_logo.png') }}" style="max-width: 200px; margin-top: 10px;">
                                    </center>
                                    @error('logo') {{-- Corregido: comillas --}}
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="row">
                                    {{-- Nombre --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nombre</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre', $configuracion->nombre ?? '')}}" name="nombre" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Descripción --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Descripción</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('descripcion', $configuracion->descripcion ?? '') }}" name="descripcion" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Dirección --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Dirección</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <input class="form-control" value="{{ old('direccion', $configuracion->direccion ?? '') }}" name="direccion" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Teléfono --}}
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Teléfono</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span> {{-- Corregido: span --}}
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('telefono', $configuracion->telefono ?? '') }}" name="telefono" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Divisa --}}
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Divisa</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                                </div>
                                                <select name="divisa" class="form-control" required>
                                                    <option value="">Seleccione...</option>
                                                    @foreach ($divisas as $divisa)
                                                        <option value="{{ $divisa['symbol'] }}"
                                                        {{ (old('divisa', $configuracion->divisa ?? '') == $divisa['symbol']) ? 'selected' : '' }}>
                                                            {{ $divisa['name'] }} ({{ $divisa['symbol'] }}) {{-- Corregido: concatenación --}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Más campos... --}}
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop   