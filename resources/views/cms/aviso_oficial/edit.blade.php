@extends('cms.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Editar Aviso Oficial</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            <form method="POST" action="{{ route('avisoOficial.update', $avisoOficial->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row">
                    @include('cms.aviso_oficial.fields')
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('avisoOficial.index') }}" class="btn btn-default">Cancelar</a>
            </div>

            </form>

        </div>
    </div>
@endsection
