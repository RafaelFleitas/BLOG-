@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <!-- Botão Voltar -->
            <a href="{{ route('blog.index') }}" class="btn btn-link text-decoration-none mb-4 p-0">
                <i class="bi bi-arrow-left"></i> Voltar para o início
            </a>

            <!-- Cabeçalho do Post -->
            <header class="mb-5">
                <h1 class="display-4 fw-bold mb-3">{{ $post->titulo }}</h1>
                <div class="text-muted mb-4">
                    Publicado em {{ $post->created_at->format('d/m/Y') }} às {{ $post->created_at->format('H:i') }} por {{$post->user->name}}
                </div>
                
                <!-- Imagem de Capa Grande -->
                <img src="{{ asset('storage/' . $post->imagem_caminho) }}" 
                     class="img-fluid rounded-4 shadow-sm w-100" 
                     alt="{{ $post->titulo }}"
                     style="max-height: 500px; object-fit: cover;">
            </header>

            <!-- Conteúdo da Notícia -->
            <article class="lh-lg fs-5 text-secondary">
                {!! nl2br(e($post->descricao)) !!}
            </article>

            <hr class="my-5">

            <!-- Rodapé do Artigo -->
            <div class="bg-light p-4 rounded-3 text-center">
                <p class="mb-0">Gostou da notícia? Compartilhe com seus amigos!</p>
            </div>

        </div>
    </div>
</div>
@endsection