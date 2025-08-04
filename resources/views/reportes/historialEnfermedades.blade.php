<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <title>Enfermedades del Mes</title>
  <style type="text/css">
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 12px;
      background-color: #fff;
      color: #333;
      position: relative;
      min-height: 100%;
    }
    .container {
      width: 100%;
      border-collapse: collapse;
    }

    .header {
    background-color: #2980b9;
    color: white;
    padding: 8px 15px; 
    display: flex;
    align-items: center; 
    border-bottom: 3px solid #1f6690;
    }
    
    .logo {
    width: 45px;
    height: 45px;
    background: url('{{ $logo }}') no-repeat center center;
    background-size: contain;
    margin-right: 12px;
    }

    .title-text {
    display: flex;
    flex-direction: column; 
    justify-content: center;
    }

    .title-text h1 {
    font-size: 18px;
    margin: 0;
    font-weight: bold;
    letter-spacing: 1px;
    }

    .title-text h2 {
    margin: 2px 0 0 0;
    font-size: 12px;
    font-style: italic;
    font-weight: normal;
    color: #d6eaf8;
    }


    .section-title {
      color: #2980b9;
      font-weight: bold;
      font-size: 18px;
      margin: 25px 20px 10px 20px;
      border-left: 5px solid #2980b9;
      padding-left: 10px;
    }
    
    .info {
      margin: 0 20px 20px 20px;
      font-size: 12px;
      color: #555;
      line-height: 1.5;
    }
  
    .tabla {
      border-collapse: collapse;
      width: 90%;
      margin: 0 auto;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .tabla th {
      background-color: #2980b9;
      color: white;
      text-align: left;
      padding: 10px;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .tabla td {
      padding: 8px 10px;
      font-size: 12px;
      vertical-align: middle;
    }
    .even {
      background-color: #f8f9fa;
    }

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      text-align: center;
      font-size: 10px;
      color: #999;
      padding: 8px 0;
      border-top: 1px solid #ccc;
      background-color: #fff;
    }
  </style>
</head>
<body>

<!-- Contenedor principal -->
<table class="container" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td>
      <!-- Encabezado -->
      <div class="header">
        <div class="logo"></div>
        <div class="title-text">
            <h1>Salud Perfect Hospital</h1>
            <h2>Enfermedades</h2>
        </div>
    </div>

    </td>
  </tr>

  <tr>
    <td>
      <div class="section-title">Historial de enfermedades diagnosticadas</div>
      <div class="info">
        <strong>Fecha de reporte:</strong> {{ $fecha }}<br>
        <strong>Generado por:</strong> {{ ucwords(strtolower($usuario->name)) }}
      </div>

      <!-- Tabla de datos -->
      <table class="tabla" border="1">
        <tr>
          <th>Enfermedad</th>
          <th>Diagnosticado por</th>
          <th>Fecha último diagnóstico</th>
        </tr>
        @foreach ($enfermedades as $index => $e)
          <tr class="{{ $index % 2 == 0 ? 'even' : '' }}">
            <td>{{ $e->enfermad }}</td>
            <td>{{ ucwords(strtolower($e->nombreDoctor)) }} {{ ucwords(strtolower($e->apellidoDoctor)) }}</td>
            <td>{{ ucwords(strtolower($e->fechaUltima)) }}</td>
          </tr>
        @endforeach
      </table>
    </td>
  </tr>
</table>

<!-- Footer fijo -->
<div class="footer">
  Documento generado automáticamente por el sistema de reportes — Salud Perfect Hospital
</div>

</body>
</html>
