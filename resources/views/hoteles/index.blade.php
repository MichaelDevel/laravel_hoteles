<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Logístico</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }

        /* Barra superior */
        .navbar{
            background:#198754;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 5px rgba(0,0,0,.2);
        }

        .navbar h2{
            margin:0;
        }

        .container{
            padding:20px;
        }

        h1{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        .table-container{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        th, td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }

        th{
            background:#198754;
            color:white;
        }

        /* Filas alternadas */
        tbody tr:nth-child(even){
            background:#f2f2f2;
        }

        tbody tr:hover{
            background:#dff0e3;
        }

        img{
            width:100px;
            height:70px;
            object-fit:cover;
            border-radius:8px;
        }

        /* Responsive */
        @media (max-width: 768px){

            table{
                font-size:14px;
            }

            th, td{
                padding:8px;
            }

            img{
                width:70px;
                height:50px;
            }

            .navbar{
                flex-direction:column;
                gap:5px;
                text-align:center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Sistema Logístico</h2>
        <span>Gestión de Hoteles</span>
    </div>

    <div class="container">

        <h1>Listado de Hoteles</h1>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Ciudad</th>
                        <th>Precio por Noche</th>
                        <th>Habitaciones Disponibles</th>
                        <th>Calificación</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($hoteles as $hotel)
                    <tr>
                        <td>
                            <img src="https://www.kayak.com.co/rimg/himg/44/a8/8a/ice-178163-01c8df-614698.jpg?width=836&height=607&crop=true"
                                alt="Hotel">
                        </td>

                        <td>{{ $hotel['id'] }}</td>
                        <td>{{ $hotel['nombre'] }}</td>
                        <td>{{ $hotel['descripcion'] }}</td>
                        <td>{{ $hotel['ciudad'] }}</td>
                        <td>$ {{ $hotel['precio_noche'] }}</td>
                        <td>{{ $hotel['habitaciones_disponibles'] }}</td>
                        <td>⭐ {{ $hotel['calificacion'] }}/5</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</body>
</html>