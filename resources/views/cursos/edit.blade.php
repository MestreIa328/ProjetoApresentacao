@extends('layouts.main')

@section('title', 'Editando: ' . $curso->titulo)

@section('content')
<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    <i class="bi bi-pencil-square me-2"></i> Editar Projeto: {{ $curso->titulo }}
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('cursos.update', $curso->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-bold">Título do Projeto</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" value="{{ $curso->titulo }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="resumo_card" class="form-label fw-bold">Resumo (Card)</label>
                            <textarea class="form-control" id="resumo_card" name="resumo_card" rows="2" required>{{ $curso->resumo_card }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="conteudo_pagina" class="form-label fw-bold">Conteúdo Completo</label>
                            <textarea class="form-control" id="conteudo_pagina" name="conteudo_pagina" rows="6" required>{{ $curso->conteudo_pagina }}</textarea>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded-3 border">
                            <label class="form-label fw-bold d-block mb-3">Ícone do Projeto</label>
                            <div class="d-flex align-items-center gap-4">
                                <div class="text-center">
                                    <small class="d-block text-muted mb-1">Atual</small>
                                    @if($curso->imagem_card && file_exists(public_path('img/cursos/' . $curso->imagem_card)))
                                        <img src="{{ asset('img/cursos/' . $curso->imagem_card) }}" 
                                             class="rounded-circle border shadow-sm" 
                                             style="width: 70px; height: 70px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 70px; height: 70px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <label for="image" class="form-label small">Substituir imagem (Opcional)</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                            <button type="submit" class="btn btn-warning px-4 fw-bold shadow-sm">
                                <i class="bi bi-check-lg"></i> Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection