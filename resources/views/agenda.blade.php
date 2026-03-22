<!DOCTYPE html>
<html>
<head>
    <title>Agenda de Servicios</title>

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
            text-align: center;
            font-size: 26px;
            font-weight: bold;
        }

        /* CONTENEDOR */
        .container {
            padding: 30px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* TABLA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #00a82d;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        /* BOTÓN */
        .btn {
            margin-top: 20px;
            padding: 10px 20px;
            background: #00a82d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #008f25;
        }

        /* TARJETAS */
        .cards {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .mini-card {
            flex: 1;
            background: #00a82d;
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

    </style>
</head>

<body>

<div class="header">
    Agenda / Calendario de Servicios
</div>

<div class="container">

    <!-- RESUMEN -->
    <div class="cards">
        <div class="mini-card">
            Total Servicios<br>
            <strong>{{ count($servicios) }}</strong>
        </div>

        <div class="mini-card">
            Hoy<br>
            <strong>{{ now()->format('d/m/Y') }}</strong>
        </div>

        <div class="mini-card">
            Próximos<br>
            <strong>{{ count($servicios) }}</strong>
        </div>
    </div>

    <!-- TABLA -->
    <div class="card">

        <h3>Listado de servicios programados</h3>

        <table>
            <tr>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Fecha</th>
                <th>Hora</th>
            </tr>

            @foreach($servicios as $s)
            <tr>
                <td>{{ $s->nombre }}</td>
                <td>{{ $s->tipo_servicio }}</td>
                <td>{{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($s->created_at)->format('H:i') }}</td>
            </tr>
            @endforeach

        </table>

        <a href="/admin">
            <button class="btn">← Volver al panel</button>
        </a>

    </div>

</div>

</body>
</html>