<?php

namespace App\Admin\FootballManagment\Services;

use App\Admin\FootballManagment\Repository\MatchRepository;
use App\Models\GameMatch;
use App\Models\Phase;
use App\Models\Player;
use App\Models\Roster;
use App\Models\Team;
use App\Models\Tournament;
use App\Repositories\PhaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class MatchService
{
    public function __construct(
        private MatchRepository $matchRepository
    ) {
    }

    public function create(array $data)
    {

        $data['status'] = 'scheduled'; // valor por defecto al momento de crear un partido
        // return $this->matchRepository->create($data);

        // 1. Guardas el partido y capturas el objeto recién creado
        $match = $this->matchRepository->create($data);

        // 2. Guardas la convocatoria usando el ID recién generado ($match->id)
        $this->storeConvocatoria($match, $data);

        return $match;
    }

    public function getById(int $gameMatchId)
    {
        $gameMatch = $this->matchRepository->getById($gameMatchId);

        if (!$gameMatch) {
            throw new NotFoundHttpException('ID de partido no encontrada.');
        }

        return $gameMatch;


    }


    public function listByTournament(int $tournamentId): Collection
    {
        return $this->matchRepository->getByTournament($tournamentId);
    }

    /*
     REGLAS PARA LA CREACION Y UPDATE DE PARTIDOS
     1. los partidos se crean por defecto en estado "programado" (scheduled)
     2. cuando un partido esta en estado "programado" se puede editar : (tournament_id, phase_id, home_team_id, away_team_id, match_date, status)
     3. una vez cambiado el estado a "finished" ya no se puede editar nada ni siquiera el estado
     4. cuando el partido esta en estado "live" solo se puede editar (home_score, away_score, status)
     5. se pude cambiar de estado programado a en vivo y viceversa

    */

    /*
    en caso de  haber creado (tournament_id, phase_id, home_team_id, away_team_id, match_date, status) y luego cambias a live y editas 
    (home_away, away_score, status)pero luego vas a devolver el estado a programado  lo actualiado (home_score, away_socre, status)
    se deschace  porque al ser otravez estado programdo puedes cambiar los equipos y quedaria raro

    */
    public function update(array $data, int $matchId)
    {
        // 1. Verificar existencia
        $gameMatch = $this->matchRepository->getById($matchId);
        if (!$gameMatch) {
            throw new NotFoundHttpException('ID de partido no encontrada.');
        }

        $estadoActual = $gameMatch->status; // Estado en la BD antes del cambio
        //   dd('eyd');
        // 2. Aplicar validación estricta según el estado actual
        $this->validarReglasPorEstado($estadoActual, $data);

        // 3. Resolver el problema que planteas: Si vuelve de 'live' a 'scheduled', reseteamos los goles
        if ($estadoActual === 'live' && isset($data['status']) && $data['status'] === 'scheduled') {
            /*
            • ¿Qué hace en total? Si el partido estaba en vivo, pero el usuario decidió regresarlo a programado,
            el sistema dice: "Ok, te permito regresarlo, pero yo mismo voy a meter a la fuerza en la maleta ($data) 
            que los goles de casa (home_score) y visita (away_score) vuelvan a ser 0". 
            Así se limpia el marcador automáticamente.¿Lograste ver más claro el funcionamiento del foreach con la anal
            */
            $data['home_score'] = 0;
            $data['away_score'] = 0;
        }

        if ($estadoActual === 'live' && isset($data['status']) && $data['status'] === 'finished') {

            $winner = $data['home_score'] > $data['away_score'] ? $gameMatch->homeTeam : $gameMatch->awayTeam;

            $data['winner_team_id'] = $winner->team_id;
            // dd("that tilin", $gameMatch->home_score, $gameMatch->away_score, $gameMatch, $gameMatch->awayTeam->team_id, $gameMatch->homeTeam->team_id);
        }

        // 4. Guardar los datos (ya validados y limpios)
        return $this->matchRepository->update($gameMatch, $data);
    }

    /**
     * Valida estrictamente qué campos se permiten enviar según el estado actual del partido.
     */
    private function validarReglasPorEstado(string $estadoActual, array $data): void
    {
        // REGLA 3: Si ya está finalizado, no se permite enviar NADA para actualizar
        if ($estadoActual === 'finished') {
            throw new UnprocessableEntityHttpException("El partido ya está finalizado y no se puede modificar.");
        }

        // REGLA 4: Si está en vivo, SOLO se permite actualizar home_score, away_score y status
        if ($estadoActual === 'live') {

            $camposPermitidos = ['home_score', 'away_score', 'status'];
            // dd('eyy');
            // Revisamos si el usuario envió algún campo que NO esté en la lista de permitidos
            foreach ($data as $key => $value) {
                //   dd("ojo", $key,$value);
                if (!in_array($key, $camposPermitidos)) {
                    throw new UnprocessableEntityHttpException(
                        "No puedes actualizar el campo '{$key}' mientras el partido esté EN VIVO."
                    );
                }
            }
        }

        // REGLA 2: Si está programado, se permite editar sus campos operativos.
        if ($estadoActual === 'scheduled') {

            $camposPermitidos = ['tournament_id', 'phase_id', 'home_team_id', 'away_team_id', 'match_date', 'status'];

            foreach ($data as $key => $value) {
                // Si envían 'home_score' o 'away_score' en 'scheduled', los rebotamos para evitar inconsistencias
                if (!in_array($key, $camposPermitidos)) {
                    throw new UnprocessableEntityHttpException(
                        "No puedes modificar el campo '{$key}' en un partido PROGRAMADO."
                    );
                }
            }
        }

    }
    public function delete(GameMatch $match): void
    {
        $this->matchRepository->delete($match);
    }



    private function storeConvocatoria($match, $data) //crear convocatorias automaticamente
    {

        // Opción A: Si llamas a otro repositorio o modelo directo para crear los registros
        $registros = [
            [
                'match_id' => $match->match_id,
                'team_id' => $data['home_team_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'match_id' => $match->match_id,
                'team_id' => $data['away_team_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        return Roster::insert($registros);

        // Ejemplo llamando a un repositorio de convocatoria:
        // $this->convocatoriaRepository->insertMany($registros);

        //home_team_id, away_team_id
        // $data['home_team_id']
        // $data['away_team_id']


    }

    public function showRosters(int $matchId)
    {

    // $jugadoresSinEquipo = Player::doesntHave('teams')->get();

    // dd($jugadoresSinEquipo);

        // 1. Cargamos el partido, sus equipos y los jugadores de cada equipo de una sola vez
        $game = GameMatch::with([
            'homeTeam.players',
            'awayTeam.players',
        ])->where('match_id', $matchId)->firstOrFail();


        // dd($game);

        // 2. Traemos ambas convocatorias en una sola consulta indexada por team_id
        $rosters = Roster::where('match_id', $matchId)
            ->get()
            ->keyBy('team_id'); //keyBy = la llave ya no es 0,1 (suele ser por default) sino el team_id de cada equipo, para poder acceder a la convocatoria de cada equipo sin hacer otra consulta a la BD

        /***
         * 
Ejemplo visual con tus Rosters

Sin keyBy(), Roster::where('match_id', $matchId)->get() devuelve índices numéricos:
php
[
    0 => ['roster_id' => 30, 'match_id' => 15, 'team_id' => 4], // Local
    1 => ['roster_id' => 31, 'match_id' => 15, 'team_id' => 3], // Visitante
]
Usa el código con precaución.
Al aplicar ->keyBy('team_id'), las llaves principales pasan a ser los team_id:
php
[
    4 => ['roster_id' => 30, 'match_id' => 15, 'team_id' => 4],
    3 => ['roster_id' => 31, 'match_id' => 15, 'team_id' => 3],
]
         * 
         * **/


        // dd("convocatorias: ", $rosters);

        $rosterLocal = $rosters->get($game->homeTeam->team_id);
        $rosterVisitante = $rosters->get($game->awayTeam->team_id);

        // 3. Formateamos los jugadores sin volver a consultar la BD (evitando duplicados con unique)
        $playersLocals = $this->formatPlayers($game->homeTeam->players);
        $playersVisitantes = $this->formatPlayers($game->awayTeam->players);

        return [
            'partido' => $game->only(['match_id', 'tournament_id', 'status']),
            'convocatoriaLocal' => $rosterLocal?->roster_id,
            'equipoLocal' => $game->homeTeam->only(['team_id', 'name', 'short_name']),
            'jugadores_locales' => $playersLocals,
            'cantidad_jugadores_locales' => count($playersLocals),
            'convocatoriaVisitante' => $rosterVisitante?->roster_id,
            'equipoVisitante' => $game->awayTeam->only(['team_id', 'name', 'short_name']),
            'jugadores_visitantes' => $playersVisitantes,
            'cantidad_jugadores_visitantes' => count($playersVisitantes),
            'total_jugadores' => count($playersLocals) + count($playersVisitantes),
            'total_convocatorias' => $rosters->count(),
        ];
    }

    private function formatPlayers($players): array
    {
        return $players->unique('player_id')->map(function ($player) {
            return [
                'player_id' => $player->player_id,
                'name' => trim($player->name . ' ' . $player->last_name),
                'position' => $player->position,
            ];
        })->values()->toArray();
    }

}
