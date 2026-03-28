<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f2f2f2;
        }

        /* HEADER */
        .header {
            background: #00a82d;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        /* CONTENEDOR */
        .container {
            padding: 30px;
        }

        h2 {
            margin-top: 30px;
        }

        /* CARDS */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* BOTONES */
        .btn {
            padding: 8px 12px;
            background: #00a82d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #008f25;
        }

        .logout-btn {
            background: red;
        }

        .logout-btn:hover {
            background: darkred;
        }

        /* TABLA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .empty {
            text-align: center;
            color: gray;
        }

    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div>Panel de Administrador</div>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="btn logout-btn"
            onclick="return confirm('¿Cerrar sesión?')">
            Cerrar sesión
        </button>
    </form>
</div>

<div class="container">

    <!-- GESTIÓN -->
    <h2>Gestión de Servicios y Clientes</h2>

    <div class="card">
        <table>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Servicio</th>
                <th>Fecha</th> 
                <th>Hora</th>  
                <th>Acciones</th>
            </tr>

            @forelse($servicios as $s)
            <tr>
                <td>{{ $s->nombre }}</td>
                <td>{{ $s->telefono }}</td>
                <td>{{ $s->direccion }}</td>
                <td>{{ $s->tipo_servicio }}</td>
                <td>{{ $s->fecha }}</td> 
                <td>{{ $s->hora }}</td> 
                <td>
                    <a href="/editar/{{ $s->id }}">
                        <button class="btn">Modificar</button>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty">No hay servicios registrados</td>
            </tr>
            @endforelse

        </table>
    </div>

    <!-- REPORTES -->
    <h2>Reportes</h2>

    <div class="card">
        <p>Servicio por mes</p>
        <a href="/reporte/servicios"><button class="btn">Ver reporte</button></a>
    </div>

    <div class="card">
        <p>Tipos de plagas más comunes</p>
        <a href="/reporte/plagas"><button class="btn">Ver reporte</button></a>
    </div>

    <div class="card">
        <p>Clientes frecuentes</p>
        <a href="/reporte/clientes"><button class="btn">Ver reporte</button></a>
    </div>

    <div class="card">
        <p>Agenda / Calendario</p>
        <a href="/agenda"><button class="btn">Modificar fechas</button></a>
    </div>

</div>

</body>
</html>