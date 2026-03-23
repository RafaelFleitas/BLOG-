@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ url('/admin') }}" class="btn btn-outline-secondary me-3">Voltar</a>
                <h2 class="mb-0 fw-bold">Criar Novo Post</h2>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-bold">Título da Notícia</label>
                            <input type="text" name="titulo" class="form-control" value="{{ $post->titulo }}">
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label fw-bold">Conteúdo</label>
                            <textarea name="descricao" class="form-control">{{ $post->descricao }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label>Imagem Atual:</label><br>
                            <img src="{{ asset('storage/' . $post->imagem_caminho) }}" width="150" class="mb-2 rounded shadow-sm">
                            <input type="file" name="imagem" class="form-control">
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">Publicar Notícia</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection