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

        .header {
            background: #00a82d;
            text-align: center;
            padding: 50px;
            font-size: 32px;
            font-weight: bold;
            color: white;
        }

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

        .section {
            background: white;
            margin: 20px 30px;
            padding: 20px;
            border-radius: 10px;
        }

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
            cursor: pointer;
        }

        button:hover {
            background: #008f25;
        }

        .footer {
            padding: 20px 30px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="header">
    ELIMINA LAS PLAGAS DE FORMA SEGURA
</div>

<div class="container">
    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952">

    <div class="info">
         <h2>Fumigadora Juárez</h2>
         <p>
            En Fumigadora Juárez, nos dedicamos a proteger tu hogar y negocio de las plagas. Con años de experiencia, ofrecemos servicios de control de insectos, roedores, termitas y fumigación preventiva. Nuestro equipo altamente capacitado utiliza métodos seguros y efectivos para garantizar un ambiente libre de plagas. Confía en nosotros para mantener tu espacio saludable y protegido.
        </p>
             <ul>
            <li>Soluciones efectivas y seguras.</li>
            <li>Eliminamos todo tipo de plagas.</li>
            <li>Personal capacitado.</li>
            <li>Servicio confiable.</li>
        </ul>
    </div>
</div>

<div class="section">
    <h3>¿Por qué elegirnos?</h3>
    <ul>
        <li>Experiencia en control de plagas</li>
        <li>Atención rápida</li>
        <li>Servicios garantizados</li>
        <li>Compromiso con la salud</li>
    </ul>
</div>
    
    

<div class="cards">
    <h3>Nuestros Servicios</h3>
    <div class="card"><strong>Insectos</strong><br>Cucarachas, hormigas</div>
    <div class="card"><strong>Roedores</strong><br>Ratas y ratones</div>
    <div class="card"><strong>Termitas</strong><br>Protección estructural</div>
    <div class="card"><strong>Preventivo</strong><br>Limpieza continua</div>
</div>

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

    <form action="{{ url('/guardar') }}" method="POST">
        @csrf

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="direccion" placeholder="Dirección" required>

        <select name="tipo_servicio" required>
            <option value="Control de insectos">Control de insectos</option>
            <option value="Control de roedores">Control de roedores</option>
            <option value="Tratamiento contra termitas">Tratamiento contra termitas</option>
            <option value="Fumigación preventiva">Fumigación preventiva</option>
        </select>

        <input type="date" name="fecha" required>
        <input type="time" name="hora" required>

        <button type="submit">Enviar</button>

        <!-- MENSAJE -->
        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif
    </form>
</div>

<div class="footer">
    <strong>Contáctanos</strong><br>
    Teléfono: 656 XXX XXX<br>
    Ciudad Juárez, Chihuahua
</div>

</body>
</html>