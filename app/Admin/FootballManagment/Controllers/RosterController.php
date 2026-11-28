<?php

namespace App\Admin\FootballManagment\Controllers;

use App\Admin\FootballManagment\Requests\StorePlayerRequest;
use App\Admin\FootballManagment\Requests\StoreRosterRequest;
use App\Admin\FootballManagment\Requests\UpdatePlayerRequest;
use App\Admin\FootballManagment\Services\PlayerService;
use App\Admin\FootballManagment\Services\RosterService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class RosterController extends Controller
{
    public function __construct(private RosterService $rosterService) {}

    // public function index(Request $request): JsonResponse
    // {
    //     try {
    //         $players = $this->service->getAll($request);

    //         return $this->respondOk($players, 'Jugadores obtenidos exitosamente');
    //     } catch (\Exception $e) {
    //         return $this->parseException($e);
    //     }
    // }

    // public function getById(string $player_id): JsonResponse
    // {
    //     try {
    //         $player = $this->rosterService->getById($player_id);

    //         return $this->respondOk($player, 'Jugador encontrado exitosamente');
    //     } catch (\Exception $e) {
    //         return $this->parseException($e);
    //     }
    // }

    public function store(StoreRosterRequest $request): JsonResponse
    {
        try {
            $player = $this->rosterService->store($request->validated());

            return $this->respondCreated($player, 'Convocatoria creada exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function update(UpdatePlayerRequest $request, string $player_id): JsonResponse
    {
        try {
            $player = $this->rosterService->update($request->validated(), $player_id);

            return $this->respondOk($player, 'Jugador actualizado exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function destroy(string $player_id): JsonResponse
    {
        try {
            $this->rosterService->delete($player_id);

            return $this->respondOk(null, 'Jugador eliminado exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }
}
