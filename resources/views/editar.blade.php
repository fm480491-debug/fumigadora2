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

        .header {
            background: #00a82d;
            padding: 20px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: white;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
        }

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
    </style>
</head>

<body>

<div class="header">
    Editar Servicio
</div>

<div class="container">
    <div class="form-box">

        <h2>Modificar datos</h2>

        <form action="{{ url('/actualizar/'.$servicio->id) }}" method="POST">
            @csrf

            <!-- NOMBRE -->
            <input type="text" name="nombre" value="{{ $servicio->nombre }}" required>

            <!-- TELÉFONO -->
            <input type="text" name="telefono" value="{{ $servicio->telefono }}" required>

            <!-- DIRECCIÓN -->
            <input type="text" name="direccion" value="{{ $servicio->direccion }}" required>

            <!-- TIPO DE SERVICIO -->
            <select name="tipo_servicio" required>
                <option value="Control de insectos" {{ $servicio->tipo_servicio == 'Control de insectos' ? 'selected' : '' }}>
                    Control de insectos
                </option>
                <option value="Control de roedores" {{ $servicio->tipo_servicio == 'Control de roedores' ? 'selected' : '' }}>
                    Control de roedores
                </option>
                <option value="Tratamiento contra termitas" {{ $servicio->tipo_servicio == 'Tratamiento contra termitas' ? 'selected' : '' }}>
                    Tratamiento contra termitas
                </option>
                <option value="Fumigación preventiva" {{ $servicio->tipo_servicio == 'Fumigación preventiva' ? 'selected' : '' }}>
                    Fumigación preventiva
                </option>
            </select>

            <!-- FECHA -->
            <input type="date" name="fecha" value="{{ $servicio->fecha ?? '' }}" required>

            <!-- HORA -->
            <input type="time" name="hora" value="{{ $servicio->hora ?? '' }}" required>

            <!-- BOTÓN -->
            <button type="submit" class="btn">Actualizar</button>
        </form>

    </div>
</div>

</body>
</html>