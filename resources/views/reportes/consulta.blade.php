<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Receta Médica</title>
        <!-- Estilos CSS para el diseño de la receta -->
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        @page {
           margin: 0;
        }

        .receta {
            width: 750px;
            background: #ffffff;
            padding: 20px;
        }

        .header {
            border-bottom: 2px solid #0071bc;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header-table {
            width: 100%;
        }

        .logo {
            font-size: 30px;
            color: #0071bc;
            font-weight: bold;
        }

        .doctor-info {
            font-size: 14px;
            color: #333333;
        }

        .seccion-info {
            margin-bottom: 15px;
        }

        .seccion-info td {
            padding: 5px;
            font-size: 14px;
        }

        .diagnostico {
            height: 50px;
        }

        .receta-titulo {
            font-size: 18px;
            font-weight: bold;
            color: #0071bc;
            margin-bottom: 8px;
        }

        .tabla-receta {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-receta th {
            background: #0071bc;
            color: #ffffff;
            text-align: left;
            padding: 8px;
        }

        .tabla-receta td {
            padding: 8px;
            font-size: 14px;
            vertical-align: top;
        }

        .footer {
            background: #0071bc;
            color: #ffffff;
            padding: 15px;
            font-size: 13px;
            margin-top: 20px;
        }

        .footer-table {
            width: 100%;
        }

        .footer-table td {
            vertical-align: top;
            padding: 5px;
        }

        .icono {
            font-weight: bold;
            font-size: 16px;
        }

        a {
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Contenedor principal de la receta -->

<div class="receta">
        <!-- Encabezado con logo, nombre del doctor y hospital -->
    <div class="header">
        <table class="header-table" style="width: 100%;">

            <tr>
                                <!-- Logo del hospital -->
                <td style="width: 80px; vertical-align: middle; text-align: left;">
                    <img src="{{ $logo }}" style="max-width: 80px; max-height: 60px;">
                </td>
                                <!-- Nombre del doctor -->
                <td class="logo" style="font-size: 30px; color: #0071bc; font-weight: bold; vertical-align: middle;">
                    {{ ucwords(strtolower($consulta->doctor)) }}
                </td>
                                <!-- Información del hospital -->
                <td align="right" class="doctor-info" style="vertical-align: middle;">
                    {{$consulta->idDoctor}}<br>
                    Hospital Salud Perfect
                </td>
            </tr>
        </table>
    </div>
        <!-- Información del paciente y la consulta -->

    <table class="seccion-info" width="100%">
        <tr>
            <td><b>Paciente:</b> {{ ucwords(strtolower($consulta->paciente)) }}</td>
            <td><b>Edad:</b> {{$consulta->edadPaciente}}</td>
        </tr>
        <tr>
            <td><b>Diagnóstico:</b><br><br>{{$consulta->diagnostico}}</td>
            <td><b>Fecha:</b><br><br>{{$consulta->created_at}}</td>
        </tr>
    </table>

    <div class="receta-titulo">Receta</div>
        <!-- Tabla de medicamentos si existen -->
    @if(!$medicamentos->isEmpty())
    <table class="tabla-receta" border="1">
        <tr>
            <th width="50%">Medicamentos</th>
            <th width="50%">Dosis</th>
        </tr>
            @foreach($medicamentos as $medicamento)
            <tr>
                <td>{{ ucwords(strtolower($medicamento->medicamento->nombreMedicamento)) }}</td>
                <td>{{$medicamento->dosis}}</td>
            </tr>
            @endforeach
    </table>
    @else   
            <!-- Mensaje si no hay medicamentos recetados -->
        <p>No se recetaron medicamentos</p>
    @endif
</body>
</html>
