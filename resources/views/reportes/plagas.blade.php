<h1>Plagas más comunes</h1>

<table border="1">
<tr>
    <th>Tipo</th>
    <th>Total</th>
</tr>

@foreach($datos as $d)
<tr>
    <td>{{ $d->tipo_servicio }}</td>
    <td>{{ $d->total }}</td>
</tr>
@endforeach

</table>

<a href="/admin">Volver</a>