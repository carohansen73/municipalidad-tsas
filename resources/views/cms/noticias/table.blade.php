
<div class="table-responsive p-2">
    <table  id="noticias-table" class="table table-striped" style="width:100%">
        <thead>
        <tr>
            <th>Fecha</th>
            <th>Titulo</th>

            <th>Categorias</th>
            <th>Publicada</th>
            <th>Destacada</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
            @foreach($noticias as $noticia)
            <tr>
                <td>{{ \Carbon\Carbon::parse($noticia->fecha)->format('Y-m-d')}}</td>
               <td>{{ $noticia->titulo }}</td>


                <td>
                    @foreach ($noticia->categorias as $categoria )
                        {{$categoria->nombre}}
                    @endforeach
                </td>
                <td class="text-center">
                    @if ($noticia->publicada)
                        <i class="far fa-check-circle text-success"></i>
                    @endif
                </td>
                <td class="text-center">
                    @if ($noticia->destacada)
                        <i class="far fa-check-circle text-success"></i>
                    @endif
                </td>


                <td width="120">
                        <form method="POST" action="{{ route('noticias.destroy', $noticia->id) }}">
                        @csrf
                        @method('DELETE')
                        <div class='btn-group'>
                            @can('noticias.edit')
                                <a href="{{ route('noticias.edit', [$noticia->id]) }}"  class='btn btn-default btn-xs'>
                                    <i class="far fa-edit"></i>
                                </a>
                            @endcan
                            @can('noticias.destroy')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Esta seguro que desea eliminar?')"><i class="far fa-trash-alt"></i></button>
                            @endcan
                        </div>
                        </form>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@push('page_scripts')
    <script type="text/javascript">
        $(document).ready( function () {
            $('#noticias-table').DataTable({
                "order": [[0, "desc"]],
                "language":{
                    "search":"Buscador:",
                    "emptyTable":"No se encontraron resultados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                    "infoEmpty":"Mostrando 0 a 0 de 0 miembros",
                    "infoFiltered":"(Filtrado de _MAX_ total miembros)",
                    "infoPostFix":"",
                    "Thousands":",",
                    "lengthMenu":"Mostrar _MENU_ entradas",
                    "loadingRecords":"Cargando...",
                    "processing":"Procesando...",
                    'zeroRecords':"No se encontraron resultados",
                    "paginate":{
                        "first":"Primero",
                        "last":"Ultimo",
                        "next":"Siguiente",
                        "previous":"Anterior"
                    }
                }
            });
        } );
    </script>
@endpush
