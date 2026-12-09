<?php

namespace App\Admin\FootballManagment\Controllers;

use App\Admin\FootballManagment\Requests\StoreTournamentTeamRequest;
use App\Admin\FootballManagment\Services\TournamentTeamService;
use App\Http\Controllers\Controller;
// use App\Http\Requests\StoreTournamentTeamRequest;
// use App\Http\Requests\StoreTournamentTeamRequest;
use App\Models\TournamentTeam;
// use App\Services\TournamentTeamService;
use Symfony\Component\HttpFoundation\JsonResponse;

class TournamentTeamController extends Controller
{
    public function __construct(private TournamentTeamService $service) {
        // dd('xvxvx');
    }

        public function getAll(): JsonResponse{
        try {
            $tournaments = $this->service->getAll();
            return $this->respondOk($tournaments);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

     public function getTeams($tournament_id): JsonResponse{
        try {
            $tournaments = $this->service->getTeams($tournament_id);
            return $this->respondOk($tournaments);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }


    public function getTeamsbyTournamentId($tournamentId): JsonResponse{
        try {
            $tournaments = $this->service->listTeams($tournamentId);
            return $this->respondOk($tournaments);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function store(StoreTournamentTeamRequest $request): JsonResponse {
        // dd('cxv');
        try {
            $tournamentTeam = $this->service->addTeams($request->validated());
            return $this->respondOk($tournamentTeam, "Equipos asigandos al Torneo correctamente");
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function destroy(
        TournamentTeam $tournamentTeam
    ): JsonResponse {
        $this->service->removeTeam($tournamentTeam);

        return response()->json(null, 204);
    }
}
