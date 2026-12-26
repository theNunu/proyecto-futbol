<?php

namespace App\Admin\FootballManagment\Repository;

use App\Admin\FootballManagment\Repository\PlayerRepository;
use App\Models\Roster;
use App\Models\Team;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\DB;

class RosterDetailRepository
{
    public function __construct(private PlayerRepository $repository)
    {
    }

    public function getAll(Request $request)
    {
        return $this->repository->getAll($request);
    }

    public function getById(string $playerId)
    {
        $player = $this->repository->findById($playerId);
        if (!$player) {
            throw new NotFoundHttpException('Jugador no encontrado.');
        }

        return $player;
    }

    public function store(array $data)
    {
        return $this->repository->create($data);
    }


    public function findRoster($rosterId)
    {
        return Roster::where('roster_id', $rosterId)->first();
    }

    public function findTeam($teamId)
    {
        return Team::where('team_id', $teamId)->first();
    }

    public function getPlayersOfTeam($teamId)
    {
        return DB::table('team_players')->where('team_id', $teamId)->get();
    }


}
