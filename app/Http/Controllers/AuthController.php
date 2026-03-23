<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegistroUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{

    public function areaLogin(Request $request)
    {
        return view('auth.login');
    }

    public function login(LoginUserRequest $request)
    {
        $credenciais = $request->validated();
        if(Auth::attempt($credenciais)){
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        } else {
            return back()->withErrors(['email' => 'Email ou senha errados']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }



    public function areaRegistro(Request $request)
    {
        return view('auth.registro');
    }

    public function store(RegistroUserRequest $request)
    {
        $dados = $request->validated();
        try {
            $user =  new User();
            $user->fill($dados);
            $user->password = Hash::make($dados['password']);
            $user->save();
            return redirect()->intended('/login');
            
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Email, senha ou nome inválidos']);
        }
    }

}
