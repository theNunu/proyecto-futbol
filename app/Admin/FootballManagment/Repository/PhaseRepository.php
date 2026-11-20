<?php

namespace App\Admin\FootballManagment\Repository;

use App\Admin\FootballManagment\DTOs\GetPhaseFilterDTO;
use App\Models\Phase;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Collection;

class PhaseRepository
{

    public function getAll(GetPhaseFilterDTO $filters)
    {
        return Phase::select(
            'phase_id',
            'name',
            'order',
            'has_extra_time',
            'has_penalties',
            "tournament_id"
        )->when($filters->tournamentId, function ($query, $tournamentId) {
            $query->where('tournament_id', $tournamentId);
        })
            ->when($filters->name, function ($query, $name) {
                $query->where('name', 'LIKE', '%' . $name . '%');
            })->get();
        // return Tournament::with('phases')->get();
    }
    public function getByTournament(int $tournamentId): Collection
    {
        return Phase::where('tournament_id', $tournamentId)->orderBy('order', 'asc')->orderBy('name', 'asc')->get();
    }

    public function findById(int $phaseId): ?Phase
    {
        return Phase::find($phaseId);
    }



    public function create(array $data): Phase
    {
        return Phase::create([
            'tournament_id' => $data['tournament_id'],
            'name' => $data['name'],
            'order' => $data['order'],
            'has_extra_time' => $data['has_extra_time'] ?? true,
            'has_penalties' => $data['has_penalties'] ?? true,
        ]);
    }

    public function update(Phase $phase, array $data): Phase
    {
        $phase->update($data);
        return $phase;
    }

    public function delete(Phase $phase): void
    {
        $phase->delete();
    }
}
