@isset($noticia)

<div class="row mt-4">
    @foreach ($noticia->Imgs as $imagen)
        <div class="col-sm-2 mb-1">
            <form method="POST" action="{{ route('deleteImg', $imagen->id) }}">
            @csrf
            @method('DELETE')
            {{-- <div><a href=""  onclick ="return confirm('Esta seguro que desea eliminar la imagen?')" class="float-right btn-tool  mb-1"><i class="fas fa-trash"></i></a></div> --}}

            <button type="submit" class="float-right btn btn-danger btn-xs mb-1" onclick="return confirm('Esta seguro que desea eliminar?')"><i class="far fa-trash-alt"></i></button>
            <img src="{{asset("storage/noticia_img/".$imagen->noticia_id.'/'.$imagen->img)}}" alt="{{$imagen->leyenda}}" class="img-fluid">
            </form>
        </div>
    @endforeach
</div>
@endisset
