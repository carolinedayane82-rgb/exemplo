<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SenacController extends Controller
{
    public function home() {
        return view("senac", [
            "local" => "Estou no senac",
            "endereco" => "rua Senac, 100"
        ]);
    }

    public function login(request $request) {
        $credentials = $request ->only("email", "passaword");
        print_r($credentials);

        if(Auth::attempt($credentials)) {
            echo "Usuário logado";
        } else {
            echo "Usuário não logado";
        }

    }
}
