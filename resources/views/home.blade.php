@extends('layouts.main')

@section('title', 'Portfólio - Home')

@section('content')

<div class="container-fluid p-0">
    <div id="carouselDestaque" class="carousel slide mb-5" data-bs-ride="carousel">
        
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselDestaque" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselDestaque" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselDestaque" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselDestaque" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/MinhaPessoa/Thiago-1.png" class="d-block w-100" alt="Destaque 1" style="height: 300px; object-fit: cover;">
            </div>

            <div class="carousel-item">
                <img src="img/MinhaPessoa/Thiago-2.png" class="d-block w-100" alt="Destaque 2" style="height: 300px; object-fit: cover;">
            </div>

            <div class="carousel-item">
                <img src="img/MinhaPessoa/Thiago-3.png" class="d-block w-100" alt="Destaque 3" style="height: 300px; object-fit: cover;">
            </div>

            <div class="carousel-item">
                <img src="img/MinhaPessoa/Thiago-4.png" class="d-block w-100" alt="Destaque 4" style="height: 300px; object-fit: cover;">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselDestaque" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselDestaque" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
    </div>
</div>

    

    <div class="text-center mb-5">
        <a href="{{ route('cursos.create') }}" class="btn btn-success btn-lg shadow-sm rounded-pill">
            <i class="bi bi-plus-lg"></i> Adicionar Novo Projeto
        </a>
    </div>

    <div class="row px-3">
        @foreach($cursos as $curso)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if($curso->imagem_card && file_exists(public_path('img/cursos/' . $curso->imagem_card)))
                                <img src="{{ asset('img/cursos/' . $curso->imagem_card) }}" 
                                     alt="{{ $curso->titulo }}" 
                                     class="rounded-circle border shadow-sm"
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white shadow-sm" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-journal-text fs-4"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="ms-3">
                            <h5 class="card-title mb-0 fw-bold text-dark">{{ $curso->titulo }}</h5>
                            <small class="text-muted">Projeto #{{ $curso->id }}</small>
                        </div>
                    </div>

                    <p class="card-text text-secondary" style="font-size: 0.95rem;">
                        {{ Str::limit($curso->resumo_card, 120) }}
                    </p>
                </div>

                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
                    <a href="{{ route('cursos.detalhes', $curso->id) }}" class="btn btn-sm btn-outline-primary px-3">
                        Detalhes
                    </a>
                    
                    <div class="btn-group">
                        <a href="{{ route('cursos.edit', $curso->id) }}" class="btn btn-sm btn-light text-warning" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('cursos.destroy', $curso->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apagar este curso?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light text-danger" title="Excluir">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .transition { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-shadow:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

@endsection