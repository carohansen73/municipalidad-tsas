@extends('cms.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Editar Seccion </h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            <form method="POST" action="{{ route('seccionInformacion.update', $seccionInformacion->id) }}">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row">
                    @include('cms.seccion_informacion.fields')
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('seccionInformacion.index') }}" class="btn btn-default">Cancelar</a>
            </div>

            </form>

        </div>
    </div>
@endsection
