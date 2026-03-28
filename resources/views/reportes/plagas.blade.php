<!DOCTYPE html>
<html>
<head>
    <title>Plagas más comunes</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            margin: 0;
        }

        .header {
            background: #00a82d;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #00a82d;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #00a82d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #008f25;
        }
    </style>
</head>

<body>

<div class="header">
    Panel de Estadísticas
</div>

<div class="container">
    <div class="card">

        <h1>Plagas más comunes</h1>

        <table>
            <tr>
                <th>Tipo de Servicio</th>
                <th>Total</th>
            </tr>

            @foreach($datos as $d)
            <tr>
                <td>{{ $d->tipo_servicio }}</td>
                <td>{{ $d->total }}</td>
            </tr>
            @endforeach

        </table>

        <a href="/admin" class="btn">⬅ Volver</a>

    </div>
</div>

</body>
</html>