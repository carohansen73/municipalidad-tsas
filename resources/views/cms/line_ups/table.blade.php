<div class="table-responsive">
    <table class="table" id="lineUps-table">
        <thead>
            <tr>
                <th>Artista</th>
                <th>Fecha</th>
                <th>Img</th>
                <th>Estado</th>
                <th colspan="3">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lineUps as $lineUp)
                <tr>
                    <td>{{ $lineUp->artista }}</td>
                <td>{{ $lineUp->fecha }}</td>
                <td>{{ $lineUp->img }}</td>
                <td>
                   <form action="{{ route('lineup.activar', $lineUp) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="custom-control custom-switch">
                            <input
                                type="checkbox"
                                class="custom-control-input"
                                id="activar-{{ $lineUp->id }}"
                                name="activa"
                                value="1"
                                onchange="this.form.submit()"
                                {{ $lineUp->activa ? 'checked' : '' }}
                            >
                            <label class="custom-control-label" for="activar-{{ $lineUp->id }}"></label>
                        </div>
                    </form>

                </td>
                    <td width="120">
                        <form method="POST" action="{{ route('lineUps.destroy', $lineUp->id) }}">
                        @csrf
                        @method('DELETE')
                        <div class='btn-group'>
                            <a href="{{ route('lineUps.show', [$lineUp->id]) }}"
                            class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            @can('lineUps.edit')
                            <a href="{{ route('lineUps.edit', [$lineUp->id]) }}"
                            class='btn btn-default btn-xs'>
                                <i class="far fa-edit"></i>
                            </a>
                            @endcan
                            @can('lineUps.destroy')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure?')"><i class="far fa-trash-alt"></i></button>
                            @endcan
                        </div>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
