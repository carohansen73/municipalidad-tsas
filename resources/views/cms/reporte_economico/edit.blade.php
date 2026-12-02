@extends('cms.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Reporte Economico</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            <form method="POST" action="{{ route('reporteEconomico.update', $reporteEconomico->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row">
                    @include('cms.reporte_economico.fields')
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('reporteEconomico.index') }}" class="btn btn-default">Cancelar</a>
            </div>

            </form>

        </div>
    </div>
@endsection
