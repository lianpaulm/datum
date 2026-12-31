<?php

namespace App\Models;

use App\Enums\ArchitectureApproach;
use App\Enums\InterfaceApproach;
use App\Enums\ProjectStageNumber;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'description', 'icon', 'current_stage', 'architecture_approach', 'interface_approach', 'archived_at'])]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'current_stage' => ProjectStageNumber::class,
            'architecture_approach' => ArchitectureApproach::class,
            'interface_approach' => InterfaceApproach::class,
            'archived_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return HasOne<ProjectBrief, $this> */
    public function brief(): HasOne
    {
        return $this->hasOne(ProjectBrief::class);
    }

    /** @return HasMany<Requirement, $this> */
    public function requirements(): HasMany
    {
        return $this->hasMany(Requirement::class);
    }

    /** @return HasMany<ProjectStage, $this> */
    public function stages(): HasMany
    {
        return $this->hasMany(ProjectStage::class);
    }
}
