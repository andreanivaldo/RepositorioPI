<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class curso extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            'Profissional'=>'Programador Full Stack',
            'Profissional'=>'Designer Gráfico',
            'Profissional'=>'Resíduos Sólidos',
            'Profissional'=>'Programador Web',
            'Profissional'=>'Bartender',
            'Profissional'=>'Cozinheiro',
            'Profissional'=>'Técnico em Desenvolvimento de Sistemas',
            'Profissional'=>'Programador de Dispositivos Móveis',
        ];

        foreach ($cargos as $tipo=>$cargo) {
            DB::table('curso')->insert([
                'nome_curso' => trim($cargo),
                 'tipo_curso' => trim($tipo),
                 'carga_horaria_curso'=> 240,
                'periodo_curso' => 'Noturno',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
          
        }
    }
}
