@extends('layouts.main')

@section('title', $curso->titulo)

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $curso->titulo }}</li>
              </ol>
            </nav>

            <h1 class="display-4 fw-bold mt-4">{{ $curso->titulo }}</h1>
            <p class="lead text-muted border-start ps-3 mt-3">
                {{ $curso->resumo_card }}
            </p>

            @if($curso->imagem_card)
                <img src="/img/cursos/{{ $curso->imagem_card }}" class="img-fluid rounded-4 shadow-lg my-4 w-100" style="max-height: 500px; object-fit: cover;" alt="{{ $curso->titulo }}">
            @endif

            <div class="mt-5 fs-5 lh-lg article-content" style="text-align: justify;">
                {!! nl2br(e($curso->conteudo_pagina)) !!}
            </div>

            <hr class="my-5">

            <div class="d-flex gap-3 mt-4">
                <a href="/" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar para Home
                </a>
                <a href="{{ route('cursos.edit', $curso->id) }}" class="btn btn-warning">
                    Editar este conteúdo
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .article-content {
        color: #2c3e50;
        font-family: 'Georgia', serif; /* Estilo mais clássico para textos teológicos */
    }
</style>
@endsection