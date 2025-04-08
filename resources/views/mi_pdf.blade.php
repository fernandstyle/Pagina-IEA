<!DOCTYPE html>
<html>
<head>
    <title>Listado de Tenencia de Bienes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .header .left {
            font-weight: bold;
            font-size: 12px;
        }

        .responsable {
            text-align: left;
            font-size: 12px;
            margin-bottom: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th, td {
            border: 1px solid black;
            padding: 4px;
            font-size: 9px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        td.descripcion {
            text-align: left;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    @foreach($equiposAgrupados as $encargadoId => $equipos)
        <div class="header">
            <div class="left">
                UNIVERSIDAD MAYOR DE SAN ANDRÉS<br>
                DIRECCIÓN ADMINISTRATIVA
            </div>
            <div style="text-align: center; flex: 1;">
                LISTADO DE TENENCIA DE BIENES
            </div>
            <div style="text-align: right;">
                Fecha: {{ \Carbon\Carbon::now()->format('d/m/Y') }}<br>
                Página: {{ $loop->iteration }}
            </div>
        </div>

        <div class="responsable">
            RESPONSABLE: 
            {{ $encargadoId === 'sin_encargado' ? 'SIN ENCARGADO' : $equipos->first()->encargado->nombre }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>N°</th>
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
                @foreach($equipos as $index => $equipo)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $equipo->placa }}</td>
                        <td>{{ $equipo->ambiente->piso->edificio->predio->nombre_predio ?? '-' }}</td>
                        <td>{{ $equipo->ambiente->piso->edificio->nombre_edificio ?? '-' }}</td>
                        <td>{{ $equipo->ambiente->piso->nombre_piso ?? '-' }}</td>
                        <td>{{ $equipo->ambiente->nombre_ambiente ?? '-' }}</td>
                        <td class="descripcion">{{ $equipo->descripcion }}</td>
                        <td>{{ $equipo->codigo_anterior }}</td>
                        <td>{{ $equipo->placa_anterior }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
