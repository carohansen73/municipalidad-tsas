<div class="table-responsive">
    <table class="table" id="rols-table">
        <thead>
        <tr>
            <th>Nombre</th>
            <th colspan="3">Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rols as $rol)
            <tr>
                <td>{{ $rol->name }}</td>

                <td width="120">
                    <form method="POST" action="{{ route('rols.destroy', $rol->id) }}">
                    @csrf
                    @method('DELETE')
                    <div class='btn-group'>
                        @can('rols.edit')
                            <a href="{{ route('rols.edit', [$rol->id]) }}" class='btn btn-default btn-xs'>
                                <i class="far fa-edit"></i>
                            </a>
                        @endcan
                        @can('rols.destroy')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Seguro que desea eliminar?')"><i class="far fa-trash-alt"></i></button>
                        @endcan
                    </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
