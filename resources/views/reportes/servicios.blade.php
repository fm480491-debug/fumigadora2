<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Servicios</title>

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

    </style>
</head>

<body>

<div class="header">
    Reporte: Servicios por Mes
</div>

<div class="container">

    <div class="card">

        <h3>Total de servicios por mes</h3>

        <table>
            <tr>
                <th>Mes</th>
                <th>Total</th>
            </tr>

            @foreach($datos as $d)
            <tr>
                <td>{{ $d->mes }}</td>
                <td>{{ $d->total }}</td>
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