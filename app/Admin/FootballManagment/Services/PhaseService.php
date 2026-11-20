<?php

namespace App\Admin\FootballManagment\Services;

use App\Admin\FootballManagment\DTOs\GetPhaseFilterDTO;
use App\Admin\FootballManagment\Repository\PhaseRepository;
use App\Models\Phase;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class PhaseService
{
    public function __construct(
        private PhaseRepository $repository
    ) {
    }
    public function getAll(GetPhaseFilterDTO $filters)
    {
        $phases = $this->repository->getAll($filters);


        return $phases;
    }

    public function getPhasesByTournamentId($tournamentId)
    {
        if (!ctype_digit($tournamentId)) {
            throw new \InvalidArgumentException('El ID debe ser un número entero.');
        }
        $tournament = Tournament::where('tournament_id', $tournamentId)->first();

        if (!$tournament) {
            throw new NotFoundHttpException('ID del Torneo no encontrada.');
        }

        $phases = $this->repository->getByTournament($tournament->tournament_id);
        
        return [
            "tournament" => $tournament,
            "phases" => $phases
        ];
    }

    public function store(array $data): array
    {
        $phase = $this->repository->create($data);

        $phase->load('tournament.phases');

        return [
            'tournament' => $phase->tournament
        ];
    }

    public function update($phaseId, array $data)
    {
        if (!ctype_digit($phaseId)) {
            throw new \InvalidArgumentException('El ID debe ser un número entero.');
        }

        $phase = $this->repository->findById($phaseId);

        if (!$phase) {
            throw new NotFoundHttpException('ID de la Fase no encontrada.');
        }
        $phase = $this->repository->update($phase, $data);

        // Cargar torneo con TODAS sus fases
        $phase->load('tournament.phases');

        return [
            'tournament' => $phase->tournament
        ];

        // return $phase->load('tournament');
    }

    public function delete(Phase $phase): void
    {
        $this->repository->delete($phase);
    }
}
