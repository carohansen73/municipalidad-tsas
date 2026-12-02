@extends('cms.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Editar Rol</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            <form method="POST" action="{{ route('rols.update', $rol->id) }}">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row">
                    @include('cms.rols.fields')
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('rols.index') }}" class="btn btn-default">Cancelar</a>
            </div>

            </form>

        </div>
    </div>
@endsection
