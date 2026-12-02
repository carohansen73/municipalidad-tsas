<!-- Titulo Field -->
<div class="col-sm-12">
    <label for="titulo">Titulo:</label>
    <p>{{ $avisoOficial->titulo }}</p>
</div>

<!-- Descripcion Field -->
<div class="col-sm-12">
    <label for="descripcion">Descripcion:</label>
    <p>{{ $avisoOficial->descripcion }}</p>
</div>

<!-- Nombre Field -->
<div class="col-sm-12">
    <label for="nombre">Archivo:</label>
    <p><a href="{{url('/storage/archivos/boletin_oficial/avisos/'.$avisoOficial->nombre)}}" target="_blank" >  {{ $avisoOficial->nombre}} </a></p>
</div>



<!-- Area Field -->
<div class="col-sm-12">
    <label for="area">Area:</label>
    <p>{{ $avisoOficial->area }}</p>
</div>

<!-- Fecha Field -->
<div class="col-sm-12">
    <label for="fecha">Fecha:</label>
    <p> {{ \Carbon\Carbon::parse($avisoOficial->fecha)->format('d-m-Y')}} </p>

</div>

