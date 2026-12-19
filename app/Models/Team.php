<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $table = 'teams';
    protected $primaryKey = 'team_id';

    protected $fillable = [
        'name',
        'short_name',
        'logo_path'
    ];

    public function players()
    {
        return $this->belongsToMany(
            Player::class,   // Modelo relacionado
            'team_players',  // Nombre de tu tabla pivote
            'team_id',       // Llave foránea de Team en la pivote
            'player_id',     // Llave foránea de Player en la pivote
            'team_id',       // Llave primaria en la tabla teams
            'player_id'      // Llave primaria en la tabla players
        );
    }


    /**
     * Team participates in many tournaments
     * (future pivot table: tournament_teams)
     */
    public function tournaments(): BelongsToMany
    {
        return $this->belongsToMany(
            Tournament::class,
            'tournament_teams',
            'team_id',
            'tournament_id'
        );
    }

    /**
     * Matches where the team is local
     */
    public function homeMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'home_team_id');
    }

    /**
     * Matches where the team is away
     */
    public function awayMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'away_team_id');
    }

    public function rosters(): HasMany //Convocatoria
    {
        return $this->hasMany(
            Roster::class,
            'team_id',
            'team_id'
        );
    }
}
