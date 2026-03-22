<!DOCTYPE html>
<html>
<head>
    <title>Editar Servicio</title>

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
            font-size: 28px;
            font-weight: bold;
        }

        /* CONTENEDOR */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
        }

        /* FORMULARIO */
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #00a82d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #008f25;
        }

        .back {
            display: block;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    Editar Servicio
</div>

<!-- FORM -->
<div class="container">
    <div class="form-box">

        <h2>Modificar datos</h2>

        <form action="/actualizar/{{ $servicio->id }}" method="POST">
            @csrf

            <input type="text" name="nombre" value="{{ $servicio->nombre }}" required>
            <input type="text" name="telefono" value="{{ $servicio->telefono }}" required>
            <input type="text" name="direccion" value="{{ $servicio->direccion }}" required>

            <select name="tipo_servicio">
                <option {{ $servicio->tipo_servicio == 'Control de insectos' ? 'selected' : '' }}>
                    Control de insectos
                </option>
                <option {{ $servicio->tipo_servicio == 'Control de roedores' ? 'selected' : '' }}>
                    Control de roedores
                </option>
                <option {{ $servicio->tipo_servicio == 'Tratamiento contra termitas' ? 'selected' : '' }}>
                    Tratamiento contra termitas
                </option>
                <option {{ $servicio->tipo_servicio == 'Fumigación preventiva' ? 'selected' : '' }}>
                    Fumigación preventiva
                </option>
            </select>

            <button type="submit" class="btn">Actualizar</button>
        </form>

        <a href="/admin" class="back">← Volver al panel</a>

    </div>
</div>

</body>
</html>