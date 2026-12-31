<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStageNumber;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $owner */
        $owner = $request->user();
        $stageCount = count(ProjectStageNumber::cases());

        $projects = $owner->projects()
            ->withCount(['stages as resolved_stages' => function (Builder $stages) {
                $stages->where(function (Builder $resolved) {
                    $resolved->whereNotNull('completed_at')
                        ->orWhere(function (Builder $skipped) {
                            $skipped->whereNotNull('skipped_at')->whereIn('stage', [3, 4, 5, 8, 9]);
                        });
                });
            }])
            ->latest('updated_at')
            ->orderByDesc('id')
            ->get()
            ->map(function (Project $project) use ($stageCount) {
                $resolved = (int) $project->getAttribute('resolved_stages');

                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'icon' => $project->icon,
                    'current_stage' => $project->current_stage->value,
                    'updated_at' => $project->updated_at?->toISOString(),
                    'status' => match (true) {
                        $project->archived_at !== null => 'archived',
                        $resolved === $stageCount => 'completed',
                        default => 'in-progress',
                    },
                    'resolved_stages' => $resolved,
                    'progress' => (int) round(100 * $resolved / $stageCount),
                ];
            });

        return Inertia::render('projects/Index', ['projects' => $projects]);
    }
}
