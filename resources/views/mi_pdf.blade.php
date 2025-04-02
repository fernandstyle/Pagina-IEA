<!DOCTYPE html>
<html>
<head>
    <title>Listado de Tenencia de Bienes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .header-left {
            flex: 1;
        }

        .header-center {
            flex: 1;
            text-align: center;
        }

        .header-right {
            flex: 1;
            text-align: right;
        }

        .header img {
            max-width: 100px;
            max-height: 100px;
        }

        table {
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            font-size: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        td.descripcion {
            text-align: left;
            padding-left: 8px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">UNIVERSIDAD MAYOR DE SAN ANDRES</div>
        <div class="header-left">DIRECCION ADMINISTRATIVA</div>
        <div class="header-center">LISTADO DE TENENCIA DE BIENES</div>
        <div class="header-right">
            <table>
                <tr>
                    <td><img src="{{ public_path('img/iea_fondo.jpg') }}" alt="Logo"></td>
                    <td>{{ \Carbon\Carbon::now()->format('d/m/Y') }}</td>
                    <td id="page-number">Página 1</td>
                </tr>
            </table>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>N</th>
                <th>Placa</th>
                <th>Predio</th>
                <th>Edificio</th>
                <th>Piso</th>
                <th>Ambiente</th>
                <th>Descripción</th>
                <th>Código Anterior</th>
                <th>Placa Anterior</th>
            </tr>
        </thead>
        <tbody>
            @foreach($predios as $predio)
                @foreach($predio->edificios as $edificio)
                    @foreach($edificio->pisos as $piso)
                        @foreach($piso->ambientes as $ambiente)
                            @foreach($ambiente->equipos as $equipo)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $equipo->placa }}</td>
                                    <td>{{ $predio->nombre_predio }}</td>
                                    <td>{{ $edificio->nombre_edificio }}</td>
                                    <td>{{ $piso->nombre_piso }}</td>
                                    <td>{{ $ambiente->nombre_ambiente }}</td>
                                    <td class="descripcion">{{ $equipo->descripcion }}</td>
                                    <td>{{ $equipo->codigo_anterior }}</td>
                                    <td>{{ $equipo->placa_anterior }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Página X | {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>

    <script>
        // Obtener el número total de páginas (número de filas en la tabla)
        var totalPages = document.querySelectorAll('tbody tr').length;

        // Función para actualizar el número de página
        function updatePageNumber() {
            var currentPage = 1; // Página actualmente visible

            // Obtener el índice de la primera fila visible
            var firstVisibleRow = Array.from(document.querySelectorAll('tbody tr')).findIndex(row => row.getBoundingClientRect().top >= 0);

            // Si el índice es válido, calcular la página actual
            if (firstVisibleRow >= 0) {
                currentPage = Math.ceil((firstVisibleRow + 1) / 10); // Suponiendo 10 filas por página
            }

            // Actualizar el número de página en el pie de página
            document.getElementById('page-number').textContent = 'Página ' + currentPage + ' de ' + totalPages;
        }

        // Ejecutar la función cuando la ventana se desplace
        window.onscroll = updatePageNumber;
    </script>
</body>
</html>
