@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold"> Blog de Notícias</h1>
        <p class="lead text-muted">Fique por dentro das últimas atualizações da tecnologia.</p>
    </div>

    <div class="row">
        @forelse ($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <!-- Imagem da Notícia -->
                    <img src="{{ asset('storage/' . $post->imagem_caminho) }}" class="card-img-top" alt="{{ $post->titulo }}" style="height: 200px; object-fit: cover;">
                    
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-2">{{ $post->created_at->format('d/m/Y') }}</small>
                        <h5 class="card-title fw-bold">{{ $post->titulo }}</h5>
                        <p class="card-text text-muted">
                            {{ Str::limit($post->descricao, 100) }} <!-- Limita o texto para não quebrar o card -->
                        </p>
                        <a href="{{ route('noticia.show', $post->slug) }}" class="btn btn-primary mt-auto">Ler mais</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Nenhuma notícia publicada ainda. Volte mais tarde!</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Contador de Visitantes -->
<div class="mt-5 pt-4 border-top text-center">
    @php
        $visit = \App\Models\PageVisit::where('page_name', 'home')->first();
        $count = $visit ? $visit->visit_count : 0;
    @endphp
    <p class="text-muted">
        <i class="fas fa-eye"></i> Visitantes: <strong>{{ $count }}</strong>
    </p>
</div>
@endsection
