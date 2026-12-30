<?php

namespace App\Models;

use App\Enums\ProjectStageNumber;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['stage', 'completed_at', 'skipped_at'])]
class ProjectStage extends Model
{
    protected function casts(): array
    {
        return [
            'stage' => ProjectStageNumber::class,
            'completed_at' => 'datetime',
            'skipped_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Project, $this> */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
