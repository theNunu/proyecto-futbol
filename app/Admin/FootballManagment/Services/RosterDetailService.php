<?php

namespace App\Admin\FootballManagment\Services;

// use App\Admin\FootballManagment\Repository\PlayerRepository;

use App\Admin\FootballManagment\Repository\RosterDetailRepository;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Roster;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\DB;

class RosterDetailService
{
    public function __construct(private RosterDetailRepository $rosterDetailRepository)
    {
    }

    public function showRosters(int $matchId)
    {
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


        // dd("convocatorias: ", $rosters);

        $rosterLocal = $rosters->get($game->homeTeam->team_id);
        $rosterVisitante = $rosters->get($game->awayTeam->team_id);

        // 3. Formateamos los jugadores sin volver a consultar la BD (evitando duplicados con unique)
        $playersLocals = $this->formatPlayers($game->homeTeam->players);
        $playersVisitantes = $this->formatPlayers($game->awayTeam->players);

        return [
            'match' => $game->only(['match_id', 'status']),
            'rosters' => [
                'home' => [
                    'roster_id' => $rosterLocal?->roster_id,

                    'team' => [
                        'team_id' => $game->homeTeam->team_id,
                        'name' => $game->homeTeam->name,
                        'short_name' => $game->homeTeam->short_name,
                    ],
                    'players_count' => count($playersLocals),
                    'players' => $playersLocals
                ],

                'away' => [
                    'roster_id' => $rosterVisitante?->roster_id,

                    'team' => [
                        'team_id' => $game->awayTeam->team_id,
                        'name' => $game->awayTeam->name,
                        'short_name' => $game->awayTeam->short_name,
                    ],
                    'players_count' => count($playersVisitantes),
                    'players' => $playersVisitantes

                ],
                'summary' => [
                    'total_rosters' => $rosters->count(),
                    'total_players' => count($playersLocals) + count($playersVisitantes),
                ]

            ],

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

    public function watchAvailablePlayers(int $rosterId)
    {

        $find = $this->rosterDetailRepository->findRoster($rosterId);

        $team = $this->rosterDetailRepository->findTeam($find->team_id);

        $players = $this->rosterDetailRepository->getPlayersOfTeam($find->team_id);

        $playersFound = Player::whereIn('player_id', $players->pluck('player_id'))->get();

        return [
            'roster_id' => $find->roster_id,
            'team' => [
                'team_id' => $team->team_id,
                'name' => $team->name
            ],

            'players_count' => $players->count(),

            'players' => $playersFound->map(function ($player) {
                return [
                    'player_id' => $player->player_id,
                    'name' => trim($player->name . ' ' . $player->last_name),
                    'position' => $player->position,
                ];
            })->values()->toArray()
        ];
    }

    public function playersToRosters(int $rosterId, array $players)
    {

        $roster = $this->rosterDetailRepository->findRoster($rosterId);

        if (!$roster) {
            throw new NotFoundHttpException('Convocatoria no encontrada. ');
        }
        //  dd($roster, $roster->team_id);
        // 2. Con nombres genéricos (común en tutoriales)

        $playersToAdd = $this->saveToRoster($rosterId, $players, $roster);
        // $playersToAdd->toArray()->;

        return [
            'roster_id' => $rosterId,
            'players_added' => $playersToAdd,
        ];
        // dd('waza', $playersToAdd);
        // dd($rosterId, $players);
        // return "tralalelo";
    }

    private function saveToRoster(int $rosterId, array $players, $roster)
    {
        $playersToAdd = [];
        foreach ($players as $key => $value) {
            $player = Player::where('player_id', $value)->first();

            if (!$player) {
                throw new NotFoundHttpException('No existe el Jugador. ');
            } else {
                $exist = DB::table('team_players')->where('player_id', $value)->where('team_id', $roster->team_id)->first();

                if (!$exist) {
                    throw new NotFoundHttpException('El jugador no pertenece al equipo de la convocatoria.');
                }
                // $value = $player->player_id
            }

            $playersToAdd[] = [
                'roster_id' => $rosterId,
                'player_id' => $value,
                'created_at' => now(),
                'updated_at' => now()
            ];
            // dd($players, $key, $value);
        }

        DB::table('roster_players')->insertOrIgnore($playersToAdd);

        return $playersToAdd;

    }



}
