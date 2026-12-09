<?php

namespace App\Admin\FootballManagment\Services;

use App\Admin\FootballManagment\Repository\PlayerRepository;
use App\Models\GameMatch;
use App\Models\Roster;
use App\Models\Team;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
class RosterService
{
    public function __construct(private PlayerRepository $repository)
    {
    }

    public function getAll(Request $request)
    {
        return $this->repository->getAll($request);
    }

    public function getById(int $rosterId)
    {


        $roster = Roster::where('team_id', $rosterId)->first();

        if (!$roster) {
            throw new NotFoundHttpException('Convocatoria no encontrado.');
        } //CREAO QUE LA VOY A BORRAR

        return $roster->load('teams');

        // $player = $this->repository->findById($playerId);
        // if (!$player) {
        //     throw new NotFoundHttpException('Jugador no encontrado.');
        // }

        // return $player;
    }

    public function store(array $data)
    {
        $team = Team::where('team_id', $data["team_id"])->first();

        if (!$team) {
            throw new NotFoundHttpException('Equipo no encontrado.');
        }

        // 1. Verificas si la relación ya existe (consulta SQL súper rápida)
        if ($team->rosters()->exists()) {
            throw new BadRequestHttpException('El equipo ya tiene accionado una convocatoria');

        } //hacrer lo msimo con pattidos

        $game = GameMatch::where('match_id', $data["match_id"])->first();

        if (!$game) {
            throw new NotFoundHttpException('Partido no encontrado.');
        }

        // 1. Verificas si la relación ya existe (consulta SQL súper rápida)
        if ($game->rosters()->exists()) {
            throw new BadRequestHttpException('El Partido ya tiene accionado una convocatoria');
        }

        // Si el estado NO es 'F' (es decir, es 'A', 'B' o cualquier otro), bloqueamos
        if ($game->status == 'finished') {
            throw new BadRequestHttpException("No se puede guardar porque el estado actual del partido es 'finished'. Solo se permite cuando está en estado Emision.");
        }

        $roster = Roster::create([
            'team_id' => $team->team_id,
            'match_id' => $game->match_id,
        ]);

        return $roster;
    }

    public function update(array $data, string $playerId)
    {
        $player = $this->repository->findById($playerId);
        if (!$player) {
            throw new NotFoundHttpException('Jugador no encontrado.');
        }

        return $this->repository->update($player, $data);
    }

    public function delete(string $playerId)
    {
        $player = $this->repository->findById($playerId);
        if (!$player) {
            throw new NotFoundHttpException('Jugador no encontrado.');
        }

        $this->repository->delete($player);
    }
}
