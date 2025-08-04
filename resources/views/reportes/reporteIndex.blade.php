@extends('layoutsH.home')

@section('title', 'Reportes')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 70vh; font-family: 'Poppins', sans-serif;">
  <h1 class="mb-5">Menú de Reportes</h1>

  <div class="d-flex justify-content-center gap-4 flex-nowrap" style="max-width: 900px; width: 100%; overflow-x: auto;">

    <a href="/reporte-doctores" class="btn-report" title="Reporte de doctores" target="_blank" rel="noopener noreferrer">
      <i class="bi bi-person-badge"></i>
      <span class="btn-text">Doctores</span>
    </a>

    <a href="/reporte-enfermedades-mes" class="btn-report" title="Enfermedades con más casos" target="_blank" rel="noopener noreferrer">
      <i class="bi bi-virus"></i>
      <span class="btn-text">Enfermedades</span>
    </a>

    <a href="/reporte/stock-medicamentos" class="btn-report" title="Medicamentos con stock bajo" target="_blank" rel="noopener noreferrer">
      <i class="bi bi-capsule"></i>
      <span class="btn-text">Stock bajo</span>
    </a>

    <a href="/reporte/medicamentos-uso" class="btn-report" title="Medicamentos suministrados" target="_blank" rel="noopener noreferrer">
      <i class="bi bi-box-seam"></i>
      <span class="btn-text">Suministrados</span>
    </a>

  </div>
</div>

<style>
  .btn-report {
    --primary: rgb(16, 137, 211);

    background: var(--primary);
    color: white;
    border-radius: 16px;
    width: 140px;
    height: 140px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
    transition: 
      transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
      box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    user-select: none;
  }

  .btn-report i {
    font-size: 3.4rem;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .btn-report:hover,
  .btn-report:focus {
    transform: scale(1.2) translateY(-10px);
    box-shadow: 0 12px 24px rgba(16, 137, 211, 0.4);
  }

  .btn-report:hover i,
  .btn-report:focus i {
    transform: scale(1.25);
  }

  /* Animación de entrada */
  .btn-report {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeSlideUp 0.6s forwards;
  }
  .btn-report:nth-child(1) { animation-delay: 0.1s; }
  .btn-report:nth-child(2) { animation-delay: 0.3s; }
  .btn-report:nth-child(3) { animation-delay: 0.5s; }
  .btn-report:nth-child(4) { animation-delay: 0.7s; }

  @keyframes fadeSlideUp {
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* Responsive */
  @media (max-width: 767px) {
    .btn-report {
      width: 120px;
      height: 120px;
      font-size: 1rem;
    }
    .btn-report i {
      font-size: 2.6rem;
    }
  }
</style>

@endsection
