<!DOCTYPE html>
<html>
<head>
    <title>Fumigadora Juárez</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f2f2f2;
        }

        /* HEADER */
        .header {
            background: #00a82d;
            text-align: center;
            padding: 50px;
            font-size: 32px;
            font-weight: bold;
        }

        /* CONTENEDOR */
        .container {
            display: flex;
            padding: 30px;
            gap: 30px;
        }

        .container img {
            width: 45%;
            border-radius: 10px;
        }

        .info {
            width: 55%;
            font-size: 14px;
            line-height: 1.6;
        }

        /* SECCIÓN EXTRA */
        .section {
            background: white;
            margin: 20px 30px;
            padding: 20px;
            border-radius: 10px;
        }

        /* CARDS */
        .cards {
            display: flex;
            gap: 15px;
            padding: 20px 30px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            width: 25%;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* FORM */
        .form-container {
            margin: 20px 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #00a82d;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .footer {
            padding: 20px 30px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    ELIMINA LAS PLAGAS DE FORMA SEGURA
</div>

<!-- CONTENIDO -->
<div class="container">

    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952">

    <div class="info">
        <ul>
            <li>Soluciones efectivas y seguras.</li>
            <li>Eliminamos todo tipo de plagas.</li>
            <li>Personal capacitado.</li>
            <li>Servicio confiable.</li>
        </ul>
    </div>

</div>

<!-- EXPERIENCIA -->
<div class="section">
    <h3>¿Por qué elegirnos?</h3>
    <ul>
        <li>Experiencia en control de plagas</li>
        <li>Atención rápida</li>
        <li>Servicios garantizados</li>
        <li>Compromiso con la salud</li>
    </ul>
</div>

<!-- SERVICIOS -->
<div class="cards">
    <div class="card"><strong>Insectos</strong> Cucarachas, hormigas</div>
    <div class="card"><strong>Roedores</strong> Ratas y ratones</div>
    <div class="card"><strong>Termitas</strong> Protección estructural</div>
    <div class="card"><strong>Preventivo</strong> Limpieza continua</div>
</div>

<!-- MISIÓN Y VISIÓN -->
<div class="section">
    <h3>Misión</h3>
    <p>
        Brindar servicios de fumigación eficaces y seguros, protegiendo la salud de nuestros clientes.
    </p>

    <h3>Visión</h3>
    <p>
        Ser la empresa líder en control de plagas en la región, destacando por calidad, innovación y confianza.
    </p>
</div>

<!-- FORMULARIO -->
<div class="form-container">
    <h3>Formulario</h3>

    <form action="/guardar" method="POST">
        @csrf

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="direccion" placeholder="Dirección" required>

        <select name="tipo_servicio">
            <option>Control de insectos</option>
            <option>Control de roedores</option>
            <option>Tratamiento contra termitas</option>
            <option>Fumigación preventiva</option>
        </select>

        <button type="submit">Enviar</button>

        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif
    </form>
</div>

<!-- FOOTER -->
<div class="footer">
    <strong>Contáctanos</strong><br>
    Teléfono: 656 XXX XXX<br>
    Ciudad Juárez, Chihuahua
</div>

</body>
</html>