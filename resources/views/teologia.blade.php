@extends('layouts.main')

@section('title', 'Grade Curricular: Teologia Interconfessional')

@section('content')
<div class="bg-dark text-white py-4" style="min-height: 100vh;">
<div id="meuCarrossel" class="carousel slide shadow" data-bs-ride="carousel">
  
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  <div class="carousel-inner rounded-4 border border-secondary">
    
    <div class="carousel-item active">
      <img src="img/teologia/MestreTeologia1.png" class="d-block w-100" style="height: 450px; object-fit: cover; object-position: center;" alt="Mestre Teologia 1">
    </div>

    <div class="carousel-item">
      <img src="img/teologia/MestreTeologia2.png" class="d-block w-100" style="height: 450px; object-fit: cover; object-position: center;" alt="Mestre Teologia 2">
    </div>

    <div class="carousel-item">
      <img src="img/teologia/MestreTeologia3.png" class="d-block w-100" style="height: 450px; object-fit: cover; object-position: center;" alt="Mestre Teologia 3">
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#meuCarrossel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#meuCarrossel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Próximo</span>
  </button>

</div>

        <h3 class="text-info border-bottom border-secondary pb-3 mb-4">
            <i class="bi bi-mortarboard-fill me-2"></i> Disciplinas Estudadas
        </h3>
        
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 g-4">
            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-info h-100 text-center shadow">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <span class="badge bg-info text-dark mb-2">Eixo Principal</span>
                        <h6 class="card-title text-white fw-bold">Antropologia Teológica</h6>
                        <small class="text-info opacity-75">Sistemática e História</small>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-secondary h-100 text-center shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h6 class="card-title text-info fw-bold mb-0">História da Teologia Cristã</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-secondary h-100 text-center shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h6 class="card-title text-info fw-bold mb-0">Hermenêutica e Exegese</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-secondary h-100 text-center shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h6 class="card-title text-info fw-bold mb-0">Teologia Sistemática: Doutrina de Deus</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-secondary h-100 text-center shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h6 class="card-title text-info fw-bold mb-0">Fenomenologia da Religião</h6>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card bg-secondary bg-opacity-25 border-secondary h-100 text-center shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h6 class="card-title text-info fw-bold mb-0">Filosofia e Teoria da Religião</h6>
                    </div>
                </div>
            </div>
        </div>

        @if(count($cursos) > 0)
            <h3 class="text-info border-bottom border-secondary pb-3 mt-5 mb-4">Trabalhos e Artigos Adicionais</h3>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                @foreach($cursos as $curso)
                    <div class="col">
                        <div class="card bg-dark border-info border-opacity-50 h-100 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-white fw-bold mb-0">{{ $curso->titulo }}</h6>
                                <a href="{{ route('cursos.detalhes', $curso->id) }}" class="btn btn-sm btn-link text-info p-0 mt-2">Ler Mais</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection