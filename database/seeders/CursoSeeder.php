<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        // Card 1: Teologia
        Curso::create([
            'titulo' => 'Bacharelado em Teologia',
            'imagem_card' => 'https://via.placeholder.com/400x200/5b3c11/ffffff?text=Teologia',
            'resumo_card' => 'Estudos profundos sobre exegese, antropologia e história.',
            'conteudo_pagina' => 'Aqui detalharei minha jornada acadêmica em Teologia.
            
            Principais matérias:
            - Teologia Sistemática
            - Antropologia Bíblica
            - Exegese do Novo Testamento
            
            Meu TCC foca no Reducionismo Interpretativo.'
        ]);

        // Card 2: Programação
        Curso::create([
            'titulo' => 'Desenvolvimento Fullstack',
            'imagem_card' => 'https://via.placeholder.com/400x200/0d6efd/ffffff?text=Python+Laravel',
            'resumo_card' => 'Domínio de Docker, PHP, Laravel e Python.',
            'conteudo_pagina' => 'Minha evolução técnica começou com Python e agora foco em arquitetura MVC com Laravel.'
        ]);
    }
}