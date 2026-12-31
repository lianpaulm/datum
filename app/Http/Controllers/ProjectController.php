<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStageNumber;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        /** @var User $owner */
        $owner = $request->user();

        DB::transaction(function () use ($owner, $request) {
            $project = $owner->projects()->create($request->validated());

            foreach (ProjectStageNumber::cases() as $stage) {
                $project->stages()->create(['stage' => $stage]);
            }
        });

        return to_route('projects.index');
    }

    public function show(Request $request, Project $project): Response
    {
        $project = $request->user()->projects()->findOrFail($project->id);

        return Inertia::render('projects/Show', [
            'project' => $project->only('id', 'name', 'description', 'icon', 'current_stage', 'archived_at'),
            'brief' => $project->brief?->only('problem_statement', 'objectives', 'target_users', 'scope'),
            'requirements' => $project->requirements()->orderBy('id')->get(['id', 'type', 'description']),
            'completedStages' => $project->stages()->whereNotNull('completed_at')->orderBy('stage')->toBase()->pluck('stage'),
        ]);
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $project = $request->user()->projects()->findOrFail($project->id);
        $project->update($request->validated());

        return back();
    }

    public function archive(Request $request, Project $project): RedirectResponse
    {
        $project = $request->user()->projects()->findOrFail($project->id);
        abort_if($project->archived_at !== null, 409);
        $project->update(['archived_at' => now()]);

        return back();
    }

    public function restore(Request $request, Project $project): RedirectResponse
    {
        $project = $request->user()->projects()->findOrFail($project->id);
        abort_unless($project->archived_at !== null, 409);
        $project->update(['archived_at' => null]);

        return back();
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $project = $request->user()->projects()->findOrFail($project->id);
        abort_unless($project->archived_at !== null, 409);
        $project->delete();

        return to_route('projects.index');
    }
}
