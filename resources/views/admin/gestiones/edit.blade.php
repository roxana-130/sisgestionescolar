@extends('adminlte::page')

@section('content_header')
    <h1>Editar gestion educativa</h1>
    <hr>
@stop

@section('content')

    <div class="row">
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Llene los datos del formulario</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{ url('/admin/gestiones/'.$gestion->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-university"></i></span>
                                        </div>
                                    <input type="number" class="form-control" value="{{ old('nombre', $gestion->nombre) }}" 
                                        name="nombre" placeholder="Escriba aquí..." required>
                                    </div>
                                @error ('nombre')
                                <small style="color: #FF0000">{{$message}}</small>
                                @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/gestiones') }}" class="btn btn-default"><i
                                    class="fas fa-arrow-left"></i> Cancelar</a>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i>
                                    Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <!--/.card-body -->
            </div>
            <!--/.card -->
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop