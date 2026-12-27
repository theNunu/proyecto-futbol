<?php

namespace App\Admin\FootballManagment\Controllers;

use App\Admin\FootballManagment\Requests\StorePlayerRequest;
use App\Admin\FootballManagment\Requests\StoreRosterRequest;
use App\Admin\FootballManagment\Requests\UpdatePlayerRequest;
use App\Admin\FootballManagment\Services\PlayerService;
use App\Admin\FootballManagment\Services\RosterDetailService;
use App\Admin\FootballManagment\Services\RosterService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class RosterController extends Controller
{
    public function __construct(private RosterService $rosterService, private RosterDetailService $rosterDetailService)
    {
    }

    // public function index(Request $request): JsonResponse
    // {
    //     try {
    //         $players = $this->service->getAll($request);

    //         return $this->respondOk($players, 'Jugadores obtenidos exitosamente');
    //     } catch (\Exception $e) {
    //         return $this->parseException($e);
    //     }
    // }

    public function getById(int $roster_id): JsonResponse
    {
        try {
            $player = $this->rosterService->getById($roster_id);

            return $this->respondOk($player, 'Jugador encontrado exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function store(StoreRosterRequest $request): JsonResponse //CREO QU YA NO SE USAESTE ENDPOINT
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


    // FORMULARIO DE CONVOCATORIA DETALLES

    public function showRosters(int $matchId): JsonResponse
    { //Obtener la información de las dos convocatorias que se crearon automáticamente al registrar el partido,
        try {
            $players = $this->rosterDetailService->showRosters($matchId);

            return $this->respondOk($players, 'Convocatorias del partido obtenidas exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function watchAvailablePlayers(int $rosterId): JsonResponse
    { //Obtener la información de las dos convocatorias que se crearon automáticamente al registrar el partido,
        try {
            $players = $this->rosterDetailService->watchAvailablePlayers($rosterId);

            return $this->respondOk($players, 'Convocatoria del partido obtenido exitosamente');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }

    public function playersToRosters(int $rosterId, Request $request): JsonResponse
    {
        try {
            $players = $request->input('players'); // Aquí llega el array de UUIDs
            // dd($rosterId, $players);
            $players = $this->rosterDetailService->playersToRosters($rosterId, $players);
            return $this->respondOk($players, 'Guardar jugaddores a convocatoria exitosamente. ');
        } catch (\Exception $e) {
            return $this->parseException($e);
        }
    }








}
