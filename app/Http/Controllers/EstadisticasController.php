<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Voto;

class EstadisticasController extends Controller
{
    public function index()
    {
        // Traer lista REAL de alumnos del UserController
        $userController = new UserController();
        $listaReal = $userController->getUsersArray();

        // Agrupar alumnos reales por curso
        $alumnosRealesPorCurso = [];

        foreach ($listaReal as $u) {
            $curso = $u['curso'];
            if (!isset($alumnosRealesPorCurso[$curso])) {
                $alumnosRealesPorCurso[$curso] = 0;
            }
            $alumnosRealesPorCurso[$curso]++;
        }

        // Candidatos por curso (tu boleta)
        $candidatosPorCurso = [
            '1ro' => ['Partido Aventura','Movimiento Joven','Frente Futuro','Voto en blanco'],
            '2do' => ['Alianza Saber','Partido Avance','Nuevo Horizonte','Voto en blanco'],
            '3ro' => ['Frente Unidad','Partido Innovación','Cultura y Cambio','Voto en blanco'],
            '4to' => ['Revolución Verde','Fuerza Estudiantil','Progreso','Voto en blanco'],
            '5to' => ['Líderes del Mañana','Alianza Evolución','Renovación Total','Voto en blanco'],
        ];

        $data = [];

        foreach ($alumnosRealesPorCurso as $curso => $totalReales) {

            // Usuarios que votaron (BD)
            $votaron = User::where('curso', $curso)
                ->where('ha_votado', true)
                ->count();

            // Votos a candidatos de ese curso
            $votosCandidatos = [];
            if (isset($candidatosPorCurso[$curso])) {
                $votosCandidatos = Voto::whereIn('nombre_candidato', $candidatosPorCurso[$curso])
                    ->select('nombre_candidato')
                    ->selectRaw('COUNT(*) AS total')
                    ->groupBy('nombre_candidato')
                    ->pluck('total', 'nombre_candidato');
            }

            $data[$curso] = [
                'registrados_reales' => $totalReales,
                'votaron' => $votaron,
                'candidatos' => $votosCandidatos,
                'porcentaje' => $totalReales > 0 ? round(($votaron / $totalReales) * 100, 2) : 0
            ];
        }

        return view('estadisticas', compact('data'));
    }
}
