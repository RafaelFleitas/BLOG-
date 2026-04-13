<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PostsRequest;
use App\Http\Requests\PostsUpdateRequest;
use App\Mail\PostMade;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('admin.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(PostsRequest $request)
    {
        $caminhoImagem = $request->file('imagem')->store('noticias', 'public');
        $post = Post::create([
            'titulo'    => $request->titulo,
            'descricao' => $request->descricao,
            'slug'      => Str::slug($request->titulo),
            'imagem_caminho'  => $caminhoImagem,              
            'user_id'   => Auth::id(),
        ]);
        
        $users = User::all();
        Mail::to($users)->send(new PostMade($post));

        return redirect()->route('admin.index')->with('success', 'Notícia publicada com sucesso!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post->imagem_caminho) {
            Storage::disk('public')->delete($post->imagem_caminho);
        }
        $post->delete();
        return redirect()->route('admin.index')->with('success', 'Post removido com sucesso!');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.edit', compact('post'));
    }

    public function update(PostsUpdateRequest $request, $id)
    {
        $post = Post::findOrFail($id);
        $request->validate();

        $post->titulo = $request->titulo;
        $post->descricao = $request->descricao;
        $post->slug = Str::slug($request->titulo);

        if ($request->hasFile('imagem')) {
            Storage::disk('public')->delete($post->imagem_caminho);
            $post->imagem_caminho = $request->file('imagem')->store('noticias', 'public');
        }
        $post->save();
        return redirect()->route('admin.index')->with('success', 'Post atualizado com sucesso!');
    }


}
