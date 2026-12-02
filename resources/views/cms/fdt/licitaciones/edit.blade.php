@extends('cms.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Editar Licitación</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

           <form method="POST" action="{{ route('licitaciones.update', $licitacion) }}" enctype="multipart/form-data">
           @csrf
           @method('PATCH')

            <div class="card-body">
                <div class="row">
                    @include('cms.fdt.licitaciones.fields')

                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('licitaciones.index') }}" class="btn btn-default">Cancelar</a>
            </div>

            </form>




        </div>

         {{-- <div class="card"> --}}
             @include('cms.fdt.licitaciones.archivos')
         {{-- </div> --}}


    </div>
@endsection
