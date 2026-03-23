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
                            <label class="form-label fw-bold">Título</label>
                            <input type="text" name="titulo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Conteúdo</label>
                            <textarea name="descricao" class="form-control" rows="10" required></textarea>
                        </div>

                        <div class="mb-3">
                            <input type="file" name="imagem" class="form-control">
                            <small class="text-muted"></small>
                        </div>

                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection