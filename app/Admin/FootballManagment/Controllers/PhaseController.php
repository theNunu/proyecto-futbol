<?php

namespace  App\Admin\FootballManagment\Controllers;

use App\Admin\FootballManagment\DTOs\GetPhaseFilterDTO;
use App\Admin\FootballManagment\Requests\FilterPhaseRequest;
use App\Admin\FootballManagment\Requests\StorePhaseRequest;
use App\Admin\FootballManagment\Services\PhaseService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;


class PhaseController extends Controller
{
    public function __construct(
        private PhaseService $service
    ) {
    }

    public function index(FilterPhaseRequest $request): JsonResponse
    {
        try {
            $filters = GetPhaseFilterDTO::fromArray($request->validated());

            $phases = $this->service->getAll($filters );
            return $this->respondOk($phases, "Fases obtenidas correctamente. ");
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function show($tournament_id): JsonResponse
    {
        try {
            $tournaments = $this->service->getPhasesByTournamentId($tournament_id);
            return $this->respondOk($tournaments);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function getPhasesByTournamentId($tournament_id): JsonResponse
    {
        try {
            $tournaments = $this->service->getPhasesByTournamentId($tournament_id);
            return $this->respondOk($tournaments);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function store(StorePhaseRequest $request): JsonResponse
    {
        try {
            $phase = $this->service->store($request->validated());
            return $this->respondOk($phase);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function update(StorePhaseRequest $request, $phase_id): JsonResponse
    {
        try {
            $updated = $this->service->update($phase_id, $request->validated());
            return $this->respondOk($updated);
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    // public function update(
    //     StorePhaseRequest $request,
    //     Phase $phase
    // ): JsonResponse {
    //     $updated = $this->service->update($phase, $request->validated());

    //     return response()->json($updated);
    // }

    // public function destroy(Phase $phase): JsonResponse
    // {
    //     $this->service->delete($phase);

    //     return response()->json(null, 204);
    // }
}
