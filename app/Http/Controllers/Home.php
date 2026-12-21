<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\projetointegrador;

class Home extends Controller
{
    public function index()
    {
        return view('home.index');
    }
    public function pesquisa()
    {
        $pis = projetointegrador::all();

        return view('home.pesquisa', compact('pis'));
    }

    public function pi($id)
    {
        $pi = ProjetoIntegrador::where('id_pi_pk', $id)->first();


        if (!$pi) {
            return redirect()->route('home.pesquisa')->withErrors('Projeto Integrador não encontrado.');
        }

        return view('home.pi', compact('pi'));
    }

    public function filtro(Request $request)
    {
        $data = $request->all();

        $tipoCurso = $data['tipoCurso'];

        $pis = ProjetoIntegrador::where('id_curso', $tipoCurso)->get();

        if (!$pis) {
            return redirect()->route('home.pesquisa')->withErrors('Projeto Integrador não encontrado.');
        }

        return view('home.pesquisa', compact('pis'));
    }
}
