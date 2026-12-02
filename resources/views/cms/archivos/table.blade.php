<div class="table-responsive">
    <table class="table" id="archivos-table">
        <thead>
        <tr>
            <th>Nombre</th>
            <th>Nombre Agradable</th>
            <th>Seccion Id</th>
            <th>Sub Seccion</th>
            <th colspan="3">Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($archivos as $archivos)
            <tr>
                <td>{{ $archivos->nombre }}</td>
            <td>{{ $archivos->nombre_agradable }}</td>
            <td>{{ $archivos->seccion_id }}</td>
            <td>{{ $archivos->sub_seccion }}</td>
                <td width="120">
                    <form method="POST" action="{{ route('archivos.destroy', $archivos->id) }}">
                    @csrf
                    @method('DELETE')
                    <div class='btn-group'>
                        {{-- <a href="{{ route('archivos.show', [$archivos->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a> --}}
                        @can('archivos.edit')
                            <a href="{{ route('archivos.edit', [$archivos->id]) }}" class='btn btn-default btn-xs'>
                                <i class="far fa-edit"></i>
                            </a>
                        @endcan
                        @can('archivos.destroy')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Seguro que desea eliminar el archivo?')"><i class="far fa-trash-alt"></i></button>
                        @endcan
                    </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
