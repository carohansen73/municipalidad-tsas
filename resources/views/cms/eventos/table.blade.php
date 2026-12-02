<div class="table-responsive p-2">
    <table  id="eventos-table" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>Nombre</th>
                    <th>Seccion Id</th>
                <th>Img</th>
                <th>Vigente</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th >Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventos as $evento)
                <tr>
                    <td>
                        @can('eventos.edit')
                            <a href="{{ route('eventos.edit', [$evento->id]) }}" >
                                {{ $evento->nombre }}
                            </a>
                        @else
                            {{ $evento->nombre }}
                        @endcan

                    </td>
                <td>{{ $evento->seccion->nombre }}</td>
                <td>{{ $evento->img }}</td>
                <td>{{ $evento->vigente }}</td>
                <td>{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('Y-m-d')}}</td>
                <td>{{ \Carbon\Carbon::parse($evento->fecha_fin)->format('Y-m-d')}}</td>
                    <td class="text-center" width="120">
                        <form method="POST" action="{{ route('eventos.destroy', $evento->id) }}">
                        @csrf
                        @method('DELETE')
                        <div class='btn-group'>
                            @can('eventos.edit')
                                <a href="{{ route('eventos.edit', [$evento->id]) }}" class='btn btn-default btn-sm'>
                                    <i class="far fa-edit"></i>
                                </a>
                            @endcan
                            @can('eventos.destroy')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="far fa-trash-alt"></i></button>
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
            $('#eventos-table').DataTable({
                "order": [[4, "desc"]],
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
