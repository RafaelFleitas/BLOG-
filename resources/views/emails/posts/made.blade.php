<!DOCTYPE html>
<html>
<head>
    <title>Novo Post Publicado</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Olá!</h2>
    <p>Acabamos de publicar um novo artigo que pode te interessar.</p>
    
    <h3>{{ $post->title }}</h3>
    <p>{{ Str::limit($post->content, 150) }}</p> <p>
        <a href="{{ route('blog.show', $post->slug) }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Ler artigo completo
        </a>
    </p>

    <p>Obrigado por acompanhar nosso conteúdo!</p>
</body>
</html>