<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStageNumber;
use App\Enums\RequirementType;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DiscoveryController extends Controller
{
    private const array BRIEF_FIELDS = ['problem_statement', 'objectives', 'target_users', 'scope'];

    public function updateBrief(Request $request, Project $project): RedirectResponse
    {
        DB::transaction(function () use ($request, $project) {
            $project = $this->lockEditableProject($request, $project);
            $data = $request->validate(array_fill_keys(self::BRIEF_FIELDS, ['present', 'nullable', 'string', 'max:10000']));

            $project->brief()->updateOrCreate([], $data);
            $project->touch();
        });

        return back();
    }

    public function storeRequirement(Request $request, Project $project): RedirectResponse
    {
        DB::transaction(function () use ($request, $project) {
            $project = $this->lockEditableProject($request, $project);
            $project->requirements()->create($this->validateRequirement($request));
            $project->touch();
        });

        return back();
    }

    public function updateRequirement(Request $request, Project $project, Requirement $requirement): RedirectResponse
    {
        DB::transaction(function () use ($request, $project, $requirement) {
            $project = $this->lockEditableProject($request, $project);
            $project->requirements()->findOrFail($requirement->id)->update($this->validateRequirement($request));
            $project->touch();
        });

        return back();
    }

    public function destroyRequirement(Request $request, Project $project, Requirement $requirement): RedirectResponse
    {
        DB::transaction(function () use ($request, $project, $requirement) {
            $project = $this->lockEditableProject($request, $project);
            $project->requirements()->findOrFail($requirement->id)->delete();
            $project->touch();
        });

        return back();
    }

    public function complete(Request $request, Project $project): RedirectResponse
    {
        DB::transaction(function () use ($request, $project) {
            $project = $this->lockEditableProject($request, $project);
            $brief = $project->brief;

            foreach (self::BRIEF_FIELDS as $field) {
                if (blank($brief?->getAttribute($field))) {
                    throw ValidationException::withMessages(['completion' => 'Save all four project brief fields before completing this stage.']);
                }
            }

            if (! $project->requirements()->exists()) {
                throw ValidationException::withMessages(['completion' => 'Save at least one requirement before completing this stage.']);
            }

            $this->discoveryStage($project)->update(['completed_at' => now()]);
            if ($project->current_stage === ProjectStageNumber::DiscoveryAndRequirements) {
                $project->update(['current_stage' => ProjectStageNumber::ProjectPlanning]);
            } else {
                $project->touch();
            }
        });

        return to_route('projects.show', $project);
    }

    private function lockEditableProject(Request $request, Project $project): Project
    {
        $project = $request->user()->projects()->lockForUpdate()->findOrFail($project->id);
        abort_if($project->archived_at !== null || $this->discoveryStage($project)->completed_at !== null, 409);

        return $project;
    }

    private function discoveryStage(Project $project): ProjectStage
    {
        return $project->stages()->where('stage', ProjectStageNumber::DiscoveryAndRequirements->value)->firstOrFail();
    }

    /** @return array<string, mixed> */
    private function validateRequirement(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::enum(RequirementType::class)],
            'description' => ['required', 'string', 'max:10000'],
        ]);
    }
}
