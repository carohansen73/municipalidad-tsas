<!-- Seccion Id Field -->

<div class="col-sm-12">
    <label for="nombre">Nombre:</label>
    <p>{{ $evento->nombre }}</p>
</div>

<div class="col-sm-12">
    <label for="seccion_id">Seccion:</label>
    <p>{{ $evento->seccion->nombre }}</p>
</div>

<!-- Img Field -->
<div class="col-sm-12">
    <label for="img">Img:</label>
    <p>{{ $evento->img }}</p>
</div>

<!-- Fecha Inicio Field -->
<div class="col-sm-12">
    <label for="fecha_inicio">Fecha Inicio:</label>
    <p>{{ $evento->fecha_inicio }}</p>
</div>

<!-- Fecha Fin Field -->
<div class="col-sm-12">
    <label for="fecha_fin">Fecha Fin:</label>
    <p>{{ $evento->fecha_fin }}</p>
</div>

