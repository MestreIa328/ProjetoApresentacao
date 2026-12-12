<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Painel Administrativo Mestre') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Meus Projetos e Estudos</h3>
                        <a href="{{ route('cursos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                            + Adicionar Novo
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                                    <th class="py-3 px-4 text-left font-semibold">Título do Projeto</th>
                                    <th class="py-3 px-4 text-left font-semibold">Imagem Atual</th>
                                    <th class="py-3 px-4 text-center font-semibold">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach($cursos as $curso)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $curso->id }}</td>
                                        <td class="py-3 px-4 font-bold">{{ $curso->titulo }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-500">{{ $curso->imagem_card }}</td>
                                        <td class="py-3 px-4 text-center space-x-4">
                                            
                                            <a href="/cursos/edit/{{ $curso->id }}" class="text-blue-500 hover:text-blue-700 font-semibold">
                                                Editar
                                            </a>
                                            
                                            <form action="/cursos/{{ $curso->id }}" method="POST" class="inline-block" onsubmit="return confirm('Mestre, tem certeza que deseja excluir permanentemente este projeto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">
                                                    Excluir
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>