<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;
use Illuminate\Support\Facades\File;

class CursoController extends Controller
{
    public function index() {
        $search = request('search');
        $cursos = $search ? Curso::where('titulo', 'like', '%'.$search.'%')->get() : Curso::all();
        return view('home', ['cursos' => $cursos, 'search' => $search]);
    }

    public function tecnologia() {
        $cursos = Curso::where('titulo', 'like', '%Python%')
                        ->orWhere('titulo', 'like', '%PHP%')
                        ->orWhere('titulo', 'like', '%Laravel%')
                        ->orWhere('titulo', 'like', '%Programação%')
                        ->get();
        return view('tecnologia', ['cursos' => $cursos]);
    }

    public function teologia() {
        $cursos = Curso::where('titulo', 'like', '%Teologia%')
                        ->orWhere('resumo_card', 'like', '%Teologia%')
                        ->get();
        return view('teologia', ['cursos' => $cursos]);
    }

    public function create() {
        return view('cursos.create');
    }

    public function store(Request $request) {
        $curso = new Curso;
        $curso->titulo = $request->titulo;
        $curso->resumo_card = $request->resumo_card;
        $curso->conteudo_pagina = $request->conteudo_pagina;
        $curso->imagem_card = 'default.png'; 

        // Lógica de Upload (Movida para antes do redirect)
        if($request->hasFile('image') && $request->file('image')->isValid()) {
            $requestImage = $request->image;
            $extension = $requestImage->extension();
            $imageName = md5($requestImage->getClientOriginalName() . strtotime("now")) . "." . $extension;
            $requestImage->move(public_path('img/cursos'), $imageName);
            $curso->imagem_card = $imageName;
        }

        $curso->save();
        
        // Agora o redirect acontece apenas no final
        return redirect()->back()->with('msg', 'Matéria salva com sucesso!');
    }

    public function show($id) {
        $curso = Curso::findOrFail($id);
        return view('detalhes', ['curso' => $curso]);
    }

    public function edit($id) {
        $curso = Curso::findOrFail($id);
        return view('cursos.edit', ['curso' => $curso]);
    }

    public function update(Request $request, $id) {
        $curso = Curso::findOrFail($id);
        $curso->titulo = $request->titulo;
        $curso->resumo_card = $request->resumo_card;
        $curso->conteudo_pagina = $request->conteudo_pagina;

        if($request->hasFile('image') && $request->file('image')->isValid()) {
            // Deleta a imagem antiga antes de salvar a nova
            if($curso->imagem_card != 'default.png') {
                File::delete(public_path('img/cursos/' . $curso->imagem_card));
            }

            $requestImage = $request->image;
            $extension = $requestImage->extension();
            $imageName = md5($requestImage->getClientOriginalName() . strtotime("now")) . "." . $extension;
            $requestImage->move(public_path('img/cursos'), $imageName);
            $curso->imagem_card = $imageName;
        }

        $curso->save();
        return redirect('/')->with('msg', 'Curso atualizado com sucesso!');
    }

    // Apenas UM método destroy (com lógica de apagar arquivo físico)
    public function destroy($id) {
        $curso = Curso::findOrFail($id);

        if ($curso->imagem_card != 'default.png') {
            $imagePath = public_path('img/cursos/' . $curso->imagem_card);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $curso->delete();
        return redirect()->back()->with('msg', 'Matéria e imagem excluídas com sucesso!');
    }

  public function dashboard() {
    // Busca todos os cursos para listar no painel administrativo
    $cursos = Curso::all(); 
    
    // O nome 'cursos' aqui deve ser idêntico ao usado no @foreach
    return view('dashboard', ['cursos' => $cursos]);
}
}