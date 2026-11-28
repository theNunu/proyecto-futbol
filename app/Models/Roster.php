<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Roster extends Model
{
    //
    protected $table = 'rosters';

    protected $primaryKey = 'roster_id';

    protected $fillable = [
        'team_id',
        'match_id',
    ];



    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'team_id');
    }

    public function gameMatches(): HasMany
    {
        return $this->hasMany(
            GameMatch::class,
            'match_id',
            'match_id'
        );
    }

    // public function team(): BelongsTo
    // {
    //     return $this->belongsTo(
    //         Team::class,
    //         'team_id',
    //         'team_id'
    //     );
    // }
}
