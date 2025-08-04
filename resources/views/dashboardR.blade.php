@extends('layoutsH.Home')

@section('title', 'Dashboard - Salud Perfect Hospital')

@section('content')
<div class="dashboard-container">

    <!-- Encabezado -->
    <div class="dashboard-header d-flex justify-content-between align-items-center fade-in-down">
        <div class="d-flex align-items-center gap-3">
            <img src="/img/iconoNav.png" alt="Logo" class="logo-hospital">
            <h1 class="mb-0">DASHBOARD</h1>
        </div>
        <div class="chart-icon">
            <i class="bi bi-bar-chart-line"></i>
        </div>
    </div>

    <div class="row mt-4">

        <!-- Usuarios registrados -->
        <div class="col-md-4 fade-in-left">
            <h5 class="section-title">USUARIOS REGISTRADOS:</h5>
            <div class="user-item hover-scale">
                <div class="icon-circle"><img src="/img/icoTec.png" width="45"></div>
                <span>TECNICOS: {{$tecnicos}}</span>
            </div>
            <div class="user-item hover-scale">
                <div class="icon-circle"><img src="/img/icoMed.png" width="45"></div>
                <span>DOCTORES: {{$doctores}}</span>
            </div>
            <div class="user-item hover-scale">
                <div class="icon-circle"><img src="/img/icoPac.png" width="45"></div>
                <span>PACIENTES: {{$pacientes}}</span>
            </div>
        </div>

        <!-- Citas -->
        <div class="col-md-8 d-flex flex-column gap-3 fade-in-right">
            <div class="d-flex gap-3 flex-wrap">
                <div class="stat-box flex-fill hover-scale">CITAS PENDIENTES<br><span>{{$pendientes}}</span></div>
                <div class="stat-box flex-fill hover-scale">CITAS CANCELADAS<br><span>{{$canceladas}}</span></div>
                <div class="stat-box flex-fill hover-scale">CITAS ATENDIDAS<br><span>{{$atendidas}}</span></div>
            </div>

            <!-- Medicamentos y gráfico -->
            <div class="medicamentos-container d-flex flex-wrap gap-3 mt-3">
                <div class="meds-list flex-fill fade-in-up">
                    <h6 class="section-title">MEDICAMENTOS CON POCO STOCK</h6>
                    <div class="meds-header d-flex justify-content-between">
                        <span>MEDICAMENTO</span>    
                        <span>STOCK</span>
                    </div>
                    @foreach($medicamentos as $medicamento)
                    <div class="med-item hover-scale">
                        <span class="med-name">{{ ucwords(strtolower($medicamento->nombreMedicamento)) }} {{ ucwords(strtolower($medicamento->talla)) }}{{ ucwords(strtolower($medicamento->unidad)) }}</span>
                        <span class="stock-badge">{{$medicamento->stock}}</span>
                    </div>
                    @endforeach
                </div>

                <div class="chart-container flex-fill fade-in-up d-flex align-items-center justify-content-center">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('barChart').getContext('2d');

    const enfermedadesLabels = @json($enfermedades->pluck('enfermad'));
    const enfermedadesData = @json($enfermedades->pluck('total'));

    // Tonos de azul
    const blueShades = ['#048ED6', '#378FBF', '#5FA6CF', '#0064A6', '#11608C'];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: enfermedadesLabels,
            datasets: [{
                label: 'Casos diagnosticados',
                data: enfermedadesData,
                backgroundColor: blueShades,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 1200,
                easing: 'easeOutBounce',
                delay: (context) => context.dataIndex * 200
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Top 5 Enfermedades mas relevantes',
                    color: '#fff',
                    font: { size: 18, weight: 'bold' }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Casos: ${context.parsed.y}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#fff', font: { size: 14 } },
                    grid: { color: '#444' }
                },
                x: {
                    ticks: { color: '#fff', font: { size: 14 } },
                    grid: { color: '#444' }
                }
            }
        }
    });
});
</script>
@endpush
        <!-- Estilos y diseños Css y html -->

@push('styles')
<style>
.dashboard-container {
    padding: 1rem;
    color: white;
    font-family: 'Poppins', sans-serif;
}

/* Animaciones generales */
.fade-in-up { animation: fadeInUp 0.8s ease forwards; }
.fade-in-left { animation: fadeInLeft 0.8s ease forwards; }
.fade-in-right { animation: fadeInRight 0.8s ease forwards; }
.fade-in-down { animation: fadeInDown 0.8s ease forwards; }
.hover-scale { transition: transform 0.3s ease; }
.hover-scale:hover { transform: scale(1.05); }

@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
@keyframes fadeInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
@keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }


.dashboard-header {
    background: #202033;
    padding: 1rem 1.5rem;
    border-radius: 10px;
}
.dashboard-header h1 {
    font-size: 1.8rem;
    font-weight: bold;
}
.logo-hospital { height: 40px; }
.chart-icon i { font-size: 2rem; }


.section-title {
    font-weight: bold;
    margin-bottom: 1rem;
}


.user-item {
    display: flex;
    align-items: center;
    background: #0d0d1f;
    padding: 0.7rem 1rem;
    border-radius: 50px;
    margin-bottom: 1rem;
    font-weight: bold;
    gap: 0.8rem;
}
.icon-circle {
    background: #0099ff;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: white;
}


.stat-box {
    background: #2a2a40;
    border-radius: 10px;
    padding: 1rem;
    text-align: center;
    font-weight: bold;
}
.stat-box span {
    display: block;
    font-size: 1.5rem;
    margin-top: 0.3rem;
}


.meds-list {
    background: #2a2a40;
    border-radius: 10px;
    padding: 1rem;
}
.meds-header {
    font-weight: bold;
    border-bottom: 2px solid #444;
    padding-bottom: 0.5rem;
    margin-bottom: 0.8rem;
}
.med-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #3a3a55;
    border-radius: 6px;
    padding: 0.6rem 0.8rem;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.med-name { color: #cfcfe0; }
.stock-badge {
    background: #0099ff;
    color: white;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-weight: bold;
    font-size: 1rem;
    text-align: center;
}


.chart-container {
    background: #2a2a40;
    border-radius: 10px;
    min-height: 200px;
    padding: 1rem;
}
</style>
@endpush
