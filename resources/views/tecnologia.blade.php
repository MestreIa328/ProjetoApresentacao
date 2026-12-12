@extends('layouts.main')

@section('title', 'Portfólio de Tecnologia')

@section('content')
<div class="py-5" style="background-color: #000d1a; min-height: 100vh;">
    <div class="container text-white">
        
      <div class="row justify-content-center mb-5">
    <div class="col-md-10">
        <div id="carouselTech" class="carousel slide shadow-lg" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselTech" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselTech" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselTech" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner rounded-4 border border-primary">
                <div class="carousel-item active">
                    <img src="img/tecnologia/MestreTcno1.png" class="d-block w-100" style="height: 300px; object-fit: cover;">
                </div>
                <div class="carousel-item">
                    <img src="img/tecnologia/MestreTcno2.png" class="d-block w-100" style="height: 300px; object-fit: cover;">
                </div>
                <div class="carousel-item">
                    <img src="img/tecnologia/MestreTcno3.png" class="d-block w-100" style="height: 300px; object-fit: cover;">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselTech" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselTech" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
        </div>
    </div>
</div>

        <div class="text-center mb-5">
            <h2 class="fw-bold text-info mb-4">Tecnologia</h2>
            <div class="d-flex justify-content-center flex-wrap gap-4 fs-1">
                <div title="HTML5"><i class="devicon-html5-plain colored"></i><p class="fs-6">HTML</p></div>
                <div title="CSS3"><i class="devicon-css3-plain colored"></i><p class="fs-6">CSS</p></div>
                <div title="Bootstrap"><i class="devicon-bootstrap-plain colored"></i><p class="fs-6">Bootstrap</p></div>
                <div title="JavaScript"><i class="devicon-javascript-plain colored"></i><p class="fs-6">JS</p></div>
                <div title="PHP"><i class="devicon-php-plain colored"></i><p class="fs-6">PHP</p></div>
                
                <div title="Laravel"><i class="devicon-laravel-original colored"></i><p class="fs-6 text-danger">Laravel</p></div>
                <div title="Docker"><i class="devicon-docker-plain colored"></i><p class="fs-6 text-primary">Docker</p></div>
                <div title="MySQL"><i class="devicon-mysql-plain colored"></i><p class="fs-6">MySQL</p></div>
                <div title="Ubuntu"><i class="devicon-ubuntu-plain colored"></i><p class="fs-6">Ubuntu</p></div>
                <div title="Node.js"><i class="devicon-nodejs-plain colored"></i><p class="fs-6">Node</p></div>
                <div title="GitHub"><i class="bi bi-github text-white"></i><p class="fs-6">GitHub</p></div>
            </div>
        </div>

        <div class="bg-dark bg-opacity-50 p-4 rounded-4 border border-info mb-5">
            <h3 class="text-info fw-bold mb-3"><i class="bi bi-pencil-square me-2"></i>Estudos Atuais</h3>
            <div class="d-flex align-items-center gap-3">
                <i class="devicon-python-plain colored fs-1"></i>
                <div>
                    <h5 class="mb-1 text-white">Linguagem Python</h5>
                    <p class="mb-0 text-white-50">Análise de dados e dashboards com Python.</p>
                </div>
            </div>
        </div>

        <h2 class="fw-bold text-info border-bottom border-primary pb-3 mb-4">Projetos</h2>
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
            @foreach($cursos as $curso)
                <div class="col">
                    <div class="card h-100 border-info bg-dark text-white transition-card shadow">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-info mb-2">{{ $curso->titulo }}</h6>
                                <p class="card-text mb-3 text-white" style="font-size: 0.8rem; opacity: 0.9;">
                                    {{ Str::limit($curso->resumo_card, 60) }}
                                </p>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-center border-top border-secondary pt-2">
                                <span class="badge bg-primary">Projeto</span>
                                <a href="https://github.com/SEU_USUARIO" target="_blank" class="text-white fs-4 hover-info">
                                    <i class="bi bi-github"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @for ($i = count($cursos); $i < 10; $i++)
                <div class="col opacity-25">
                    <div class="card h-100 bg-transparent border-secondary border-dashed text-center">
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <small class="text-muted">Novo Repositório #{{ $i + 1 }}</small>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>

<style>
    .border-dashed { border: 2px dashed #1a334d !important; }
    .transition-card { transition: all 0.3s ease; border-width: 2px; }
    .transition-card:hover { transform: translateY(-10px); border-color: #0dcaf0; }
    .hover-info:hover { color: #0dcaf0 !important; }
</style>
@endsection