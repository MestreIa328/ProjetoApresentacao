@extends('layouts.main')

@section('title', 'Novo Projeto - Portfólio')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Adicionar Novo Estudo ou Projeto</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('cursos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Título do Projeto</label>
                    <input type="text" name="titulo" class="form-control" placeholder="Ex: Antropologia Teológica" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Resumo (Card)</label>
                    <textarea name="resumo_card" class="form-control" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Conteúdo Detalhado</label>
                    <textarea name="conteudo_pagina" class="form-control" rows="5" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Imagem de Capa</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" class="btn btn-success px-5">Salvar Agora</button>
            </form>
        </div>
    </div>
</div>
@endsection