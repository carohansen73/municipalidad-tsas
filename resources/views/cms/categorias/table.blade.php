<div class="table-responsive">
    <table class="table" id="categorias-table">
        <thead>
        <tr>
            <th>Nombre</th>
            <th colspan="3">Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categorias as $categoria)
            <tr>
                <td>{{ $categoria->nombre }}</td>
                <td width="120">
                    <form method="POST" action="{{ route('categorias.destroy', $categoria->id) }}">
                    @csrf
                    @method('DELETE')
                    <div class='btn-group'>
                        {{-- <a href="{{ route('categorias.show', [$categoria->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a> --}}
                        @can('categorias.edit')
                            <a href="{{ route('categorias.edit', [$categoria->id]) }}"  class='btn btn-default btn-xs'>
                                <i class="far fa-edit"></i>
                            </a>
                        @endcan
                        @can('categorias.destroy')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Esta seguro que desea elimiar?')"><i class="far fa-trash-alt"></i></button>
                        @endcan
                    </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
