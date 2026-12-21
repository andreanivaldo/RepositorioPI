<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use App\Models\projetointegrador;
use Illuminate\Support\Facades\Auth;

class AdmController extends Controller
{
    public function adicionar()
    {
        $tipos = Curso::pluck('nome_curso', 'id_curso_pk');



        return view('adm.adicionar')->with('tipos', $tipos);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $titulo = $data["titulo"];
        //$tipoCurso = $data["tipoCurso"];
        $curso = $data["curso"];
        $membros = $data["membros"];
        $doc01 = $data["doc01"];
        $doc02 = $data["doc02"];
        $matriculaProfessor = $data["matriculaProfessor"];
        $dataPI = $data["dataPI"];
        $descricao = $data["descricao"];

        $pi = new projetointegrador();
        $user = new \App\Models\User();

        $pi->titulo_pi = $titulo;
        $pi->descricao_pi = $descricao;
        $pi->id_turma_fk = 1;
        $pi->id_curso = $curso;
        $request->validate([
            'arquivos' => 'required|mimes:jpeg,png,jpg,gif,pdf|max:4048',
        ]);


        if ($request->hasFile('arquivos')) {
            $image = $request->file('arquivos');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('images/user', $imageName, 'local');

            //$image->move(public_path('assets/images/'),$imageName);

            $pi->url = 'storage/app/private/images/user/' . $imageName;
        } else {
            return back()->with('error', 'Falha ao carregar a imagem.');
        }

        $pi->save();

        return to_route('adm.adicionar');
    }
}
