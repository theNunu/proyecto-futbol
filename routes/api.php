<?php

use App\Admin\AdministrativeManagement\Controllers\BannersController;
use App\Admin\AdministrativeManagement\Controllers\NewsController;
use App\Admin\FootballManagment\Controllers\MatchGameController;
use App\Admin\FootballManagment\Controllers\PhaseController;
use App\Admin\FootballManagment\Controllers\PlayerController;
use App\Admin\FootballManagment\Controllers\RosterController;
use App\Admin\FootballManagment\Controllers\SeasonController;
use App\Admin\FootballManagment\Controllers\TeamController;
use App\Admin\FootballManagment\Controllers\TournamentController;
use App\Admin\FootballManagment\Controllers\TournamentTeamController;
use App\Admin\Security\Controllers\AuthController;
use App\Admin\Security\Controllers\RoleController;
use App\Admin\Security\Controllers\UserController;
use App\Erp\Controllers\RubroController;
use App\Erp\Controllers\TipoPagoController;
use App\Erp\Controllers\TransaccionController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\ModuleController;

// use App\Http\Controllers\Api\TournamentTeamController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API funcionando',
    ]);
});

Route::prefix('tournaments')->group(function () {
    Route::get('', [TournamentController::class, 'index']);
    Route::get('/{tournament_id}', [TournamentController::class, 'show']);
    Route::post('/', [TournamentController::class, 'store']);
    Route::put('{tournament_id}', [TournamentController::class, 'update']);
    Route::delete('/{tournament_id}', [TournamentController::class, 'destroy']);
});

Route::prefix('phases')->group(function () {
    Route::get('', [PhaseController::class, 'index']);
    Route::get('/{tournament_id}', [PhaseController::class, 'show']);
    Route::post('/', [PhaseController::class, 'store']);
    Route::put('{phase_id}', [PhaseController::class, 'update']);
    Route::delete('/{phase_id}', [PhaseController::class, 'destroy']);
    Route::get('/tournament/{tournament_id}', [PhaseController::class, 'getPhasesByTournamentId']);
});

// Route::prefix('seasons')->group(function () {
//     Route::get('', [SeasonController::class, 'index']);
//     Route::get('/{season_id}', [SeasonController::class, 'show']);
//     Route::post('/', [SeasonController::class, 'store']);
//     Route::put('{season_id}', [SeasonController::class, 'update']);
//     Route::delete('/{season_id}', [SeasonController::class, 'destroy']);
//     Route::patch('/{season_id}', [SeasonController::class, 'deactivate']);
// });


Route::middleware(['jwt', 'option:handle_games,modificar_temporadas'])->prefix('seasons')->group(function () {
    Route::get('', [SeasonController::class, 'index']);
    Route::get('/{season_id}', [SeasonController::class, 'show']);
    Route::post('/', [SeasonController::class, 'store']);
    Route::put('{season_id}', [SeasonController::class, 'update']);
    Route::delete('/{season_id}', [SeasonController::class, 'destroy']);
    Route::patch('/{season_id}', [SeasonController::class, 'deactivate']);
});
// Route::apiResource('teams', TeamController::class)
//     ->except(['show']);
Route::prefix('teams')->group(function () {
    Route::get('', [TeamController::class, 'index']);
    Route::post('/', [TeamController::class, 'store']);
    Route::put('{team_id}', [TeamController::class, 'update']);
    Route::delete('/{team_id}', [TeamController::class, 'destroy']);
    Route::get('/{team_id}', [TeamController::class, 'show']);
    // Route::get('/tournament/{tournament_id}', [TeamController::class, 'getPhasesByTournamentId']);
});

Route::prefix('tournament-teams')->group(function () {
    Route::get('', [TournamentTeamController::class, 'getAll']);
    Route::get('get-teams/{tournament_id}', [TournamentTeamController::class, 'getTeams']);
    Route::get('{tournament_id}', [TournamentTeamController::class, 'getTeamsbyTournamentId']);
    Route::post('/', [TournamentTeamController::class, 'store']);
    // Route::put('{team_id}', [TeamController::class, 'update']);
    // Route::delete('/{team_id}', [TeamController::class, 'destroy']);
    // Route::get('/{team_id}', [TeamController::class, 'show']);
});

Route::prefix('match-game')->group(function () {
    Route::get('', [MatchGameController::class, 'index']);
    Route::get('{match_id}', [MatchGameController::class, 'show']);
    Route::get('rosters/{match_id}', [MatchGameController::class, 'showRosters']); //prueba de ver convocatorias
    Route::post('/', [MatchGameController::class, 'store']);
    Route::put('{match_id}', [MatchGameController::class, 'update']);
});

Route::prefix('rosters')->group(function () { // FORMULARIO DE CONVOCATORIA DETALLES
    Route::get('{match_id}', [RosterController::class, 'showRosters']); //Obtener la información de las dos convocatorias que se crearon automáticamente al registrar el partido,
    Route::get('{roster_id}/available-players', [RosterController::class, 'watchAvailablePlayers']);   //Obtener los jugadores que pertenecen al equipo de esa convocatoria y que pueden ser seleccionados para el partido.
    
    Route::post('{roster_id}/players', [RosterController::class, 'playersToRosters']); //guardar el detalle de  la convocatoria

});

Route::prefix('catalogs')->group(function () {
    Route::get('', [CatalogController::class, 'index']);
    Route::get('catalog-detail', [CatalogController::class, 'getAllDetailsWithCatalog']);
    Route::post('/', [CatalogController::class, 'store']);
    Route::post('catalog-detail', [CatalogController::class, 'createDetail']);

    // Route::put('{team_id}', [TeamController::class, 'update']);
    // Route::delete('/{team_id}', [TeamController::class, 'destroy']);
    // Route::get('/{team_id}', [TeamController::class, 'show']);
});
// **********************Secutiry***********************
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [UserController::class, 'register']);
// **********************Secutiry***********************

// Route::middleware(['jwt', 'option:handle_games'])->prefix
//  nombre option viene  de bootstrap/app.php (se dio el nombre para el middleweare)
Route::middleware(['jwt', 'option:handle_roles_users'])->prefix('roles')->group(function () {

    Route::get('', [RoleController::class, 'index']);
    Route::get('{role_id', [RoleController::class, 'show']);
    Route::post('', [RoleController::class, 'store']);

});


Route::prefix('menus')->group(function () {

    Route::get('', [MenuController::class, 'index']);
    Route::post('', [MenuController::class, 'store']);
    Route::put('{menu_id}', [MenuController::class, 'changePosition']);

});

Route::prefix('modules')->group(function () {

    Route::get('', [ModuleController::class, 'index']);
    Route::post('', [ModuleController::class, 'store']);
    // Route::put('{menu_id}', [MenuController::class, 'changePosition']);

});

// Route::prefix('news')->group(function () {
//     Route::get('', [NewsController::class, 'index']);
//     Route::get('info', [NewsController::class, 'infoNews']);
//     Route::get('{news_id}', [NewsController::class, 'getById']);
//     Route::post('', [NewsController::class, 'store']);
//     Route::put('{news_id}', [NewsController::class, 'update']);
//     Route::post('{news_id}/add-media', [NewsController::class, 'addMedia']);
// });

// use App\Http\Controllers\NewsController;

Route::middleware(['jwt', 'option:news_administrator'])
    ->prefix('news')
    ->controller(NewsController::class)
    ->group(function () {

        Route::get('', 'index');
        Route::get('info', 'infoNews');
        Route::get('{news_id}', 'getById');
        Route::post('', 'store');
        Route::put('{news_id}', 'update');
        Route::post('{news_id}/add-media', 'addMedia');

    });

Route::prefix('players')->group(function () {
    Route::get('', [PlayerController::class, 'index']);
    Route::get('{player_id}', [PlayerController::class, 'getById']);
    Route::post('', [PlayerController::class, 'store']);
    Route::put('{player_id}', [PlayerController::class, 'update']);
    Route::delete('{player_id}', [PlayerController::class, 'destroy']);
});

Route::prefix('rosters')->group(function () { //convocatoria
    // Route::get('', [PlayerController::class, 'index']);
    // Route::get('{player_id}', [PlayerController::class, 'getById']);
    Route::post('', [RosterController::class, 'store']);
});


// 1. Endpoint Único para subir CUALQUIER archivo (Fotos, Videos, PDFs)
Route::prefix('files')->group(function () {
    Route::post('', [FileController::class, 'store']);
});

Route::prefix('transacciones')->group(function () {
    Route::get('', [TransaccionController::class, 'index']);
    Route::get('rubro-rendimiento', [TransaccionController::class, 'getRubroRendimiento']);
    Route::get('rubro-rendimiento/sp', [TransaccionController::class, 'getRubroRendimientoSp']);
    Route::post('', [TransaccionController::class, 'store']);
    // Route::post('', [NewsController::class, 'store']);
});

Route::prefix('rubros')->group(function () {
    Route::get('', [RubroController::class, 'index']);
    Route::get('{rubro_id}', [RubroController::class, 'getById']);
    Route::post('', [RubroController::class, 'store']);
    Route::put('{rubro_id}', [RubroController::class, 'update']);
});

Route::prefix('tipo-pagos')->group(function () {
    Route::get('', [TipoPagoController::class, 'index']);
    Route::get('{tipo_pago_id}', [TipoPagoController::class, 'getById']);
    Route::post('', [TipoPagoController::class, 'store']);
    Route::put('{tipo_pago_id}', [TipoPagoController::class, 'update']);
});

Route::prefix('banners')->group(function () {
    Route::get('', [BannersController::class, 'index']);
    Route::get('{banner_id}', [BannersController::class, 'getById']);
    Route::post('', [BannersController::class, 'store']);
    Route::put('{banner_id}', [BannersController::class, 'update']);
});
