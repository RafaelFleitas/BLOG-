@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Gerencie suas publicações abaixo.</h2>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="bi bi-plus-lg"></i> Novo Post
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Capa</th>
                            <th>Título</th>
                            <th>Data de Criação</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td class="ps-4">{{ $post->id }}</td>
                                
                                <td>
                                    <img src="{{ asset('storage/' . $post->imagem_caminho) }}" 
                                        alt="Capa" 
                                        style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                                </td>

                                <td class="fw-bold">{{ $post->titulo }}</td>

                                <td>{{ $post->created_at->format('d/m/Y H:i') }}</td>

                                <td class="text-end pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-outline-primary btn-sm">Editar</a>
                                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Nenhuma notícia encontrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection