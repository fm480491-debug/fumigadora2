<h1>Clientes frecuentes</h1>

<table border="1">
<tr>
    <th>Cliente</th>
    <th>Solicitudes</th>
</tr>

@foreach($datos as $d)
<tr>
    <td>{{ $d->nombre }}</td>
    <td>{{ $d->total }}</td>
</tr>
@endforeach

</table>

<a href="/admin">Volver</a>