<?php
namespace App\Admin\FootballManagment\Services;

use App\Admin\FootballManagment\Repository\TournamentTeamRepository;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentTeam;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
class TournamentTeamService
{
    public function __construct(private TournamentTeamRepository $repository)
    {
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getTeams($tournamentId)
    {
        $to = Tournament::with('teams')->where('tournament_id', $tournamentId)->get();
        return $to;
        // return $this->repository->getTeams();
    }

    public function addTeams(array $data): Tournament
    {

        $tournament = Tournament::where("tournament_id", $data['tournament_id'])->first();
        if (!$tournament) {
            throw new BadRequestHttpException('El Torneo que has mandado no existe');
        }

        $teamsTosave = [];

        foreach ($data['team_ids'] as $index => $teamId) {

            $found = Team::where("team_id", $teamId)->first();

            // dd($data['team_ids'], $index, $teamId);
            if (!$found) {
                throw new BadRequestHttpException('El equipo que has mandado no existe');
            } else {
                $teamsTosave[] = $teamId;
            }
        }

        // $tour = TournamentTea
        $tournament->teams()->sync($teamsTosave);

        return $tournament->load('teams');
    }

    public function listTeams(int $tournamentId): Collection
    {
        return $this->repository->getByTournament($tournamentId);
    }

    public function removeTeam(TournamentTeam $tournamentTeam): void
    {
        $this->repository->delete($tournamentTeam);
    }
}