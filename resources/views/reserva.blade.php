<!DOCTYPE html>
<html>
<head>
    <title>Nueva Reserva</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .contenedor{
            width:400px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        button{
            background:#198754;
            color:white;
            border:none;
            padding:10px;
            width:100%;
            cursor:pointer;
        }

        .mensaje{
            color:green;
            margin-bottom:15px;
        }
    </style>

</head>
<body>

<div class="contenedor">

    <h2>Nueva Reserva Turística</h2>

    @if(session('success'))
        <div class="mensaje">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/reserva">

        @csrf

        <label>Hotel</label>
        <input
            type="text"
            name="hotel"
            required
        >

        <label>Personas</label>
        <input
            type="number"
            name="personas"
            required
        >

        <button type="submit">
            Registrar Reserva
        </button>

    </form>

</div>

</body>
</html>