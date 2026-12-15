<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Unit extends Model
{
    use HasUuids;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'units';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'unit_level_id',
        'parent_id',
        'code',
        'name',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [];

    /**
     * Get the organization level of the unit.
     */
    public function level(): BelongsTo
    {
        return $this->belongsTo(UnitLevel::class, 'unit_level_id');
    }

    /**
     * Get the parent unit.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Get the direct child units.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('name');
    }

    /**
     * Get the users assigned to the unit.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'unit_user');
    }

    /**
     * Order units by the position of their level, then by name.
     */
    public function scopeOrderedByLevel(Builder $query): Builder
    {
        return $query
            ->join('unit_levels', 'unit_levels.id', '=', 'units.unit_level_id')
            ->orderBy('unit_levels.position')
            ->orderBy('units.name')
            ->select('units.*');
    }

    /**
     * Get the identifiers of every unit below this unit.
     *
     * @return list<string>
     */
    public function descendantIds(): array
    {
        return $this->children()
            ->get()
            ->flatMap(fn (self $child): array => [$child->id, ...$child->descendantIds()])
            ->all();
    }
}
