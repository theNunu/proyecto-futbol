<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Player extends Model
{
    use SoftDeletes;

    protected $table = 'players';

    protected $primaryKey = 'player_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'last_name',
        'birth_date',
        'file_id',
        'is_active',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->player_id) {
                $model->player_id = Str::uuid()->toString();
            }
        });
    }

    public function teams()
    {
        return $this->belongsToMany(
            Team::class,     // Modelo relacionado
            'team_players', // Nombre de tu tabla pivote
            'player_id',     // Llave foránea de Player en la pivote
            'team_id',       // Llave foránea de Team en la pivote
            'player_id',     // Llave primaria en la tabla players
            'team_id'        // Llave primaria en la tabla teams
        );
    }


    public function files(): BelongsTo
    {
        return $this->belongsTo(File::class, 'file_id');
    }

    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->birth_date)->age;
    }
}
