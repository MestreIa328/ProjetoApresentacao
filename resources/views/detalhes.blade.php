@extends('layouts.main')

@section('title', 'Detalhes: ' . $curso->titulo)

@section('content')
<div class="container mt-5 mb-5">
    <div class="row mb-4">
        <div class="col-12 text-center text-md-start">
            <h1 class="display-4 fw-bold text-dark border-bottom pb-3">{{ $curso->titulo }}</h1>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5 col-lg-4">
            @php
                $caminhoImagem = 'img/cursos/' . $curso->imagem_card;
                $imagemExiste = $curso->imagem_card && file_exists(public_path($caminhoImagem));
            @endphp

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden sticky-top" style="top: 100px; z-index: 1;">
                @if($imagemExiste)
                    <img src="{{ asset($caminhoImagem) }}" 
                         class="card-img-top" 
                         style="height: 350px; object-fit: cover;"
                         alt="{{ $curso->titulo }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px; border: 2px dashed #ddd;">
                        <div class="text-center text-muted">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                            <p class="px-3 mt-2">Capa indisponível no caminho: {{ $caminhoImagem }}</p>
                        </div>
                    </div>
                @endif
                <div class="card-body bg-dark text-white text-center">
                    <small class="text-uppercase fw-bold opacity-75">Imagem de Destaque</small>
                </div>
            </div>
        </div>

        <div class="col-md-7 col-lg-8">
            <div class="p-4 bg-white rounded-4 shadow-sm mb-4 border-start border-primary border-5">
                <h4 class="text-primary fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Sobre este Projeto</h4>
                <p class="lead text-secondary mb-0">
                    {{ $curso->resumo_card }}
                </p>
            </div>

            <div class="p-4 bg-white rounded-4 shadow-sm">
                <h4 class="text-dark fw-bold mb-3"><i class="bi bi-card-text me-2"></i>Descrição Completa</h4>
                <div style="font-size: 1.15rem; line-height: 1.8; text-align: justify; white-space: pre-line; color: #444;">
                    {{ $curso->conteudo_pagina }}
                </div>
            </div>

            <div class="mt-5">
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-arrow-left"></i> Voltar para o Início
                </a>
            </div>
        </div>
    </div>
</div>
@endsection