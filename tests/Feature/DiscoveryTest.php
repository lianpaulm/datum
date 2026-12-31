<?php

use App\Enums\ProjectStageNumber;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the owner can save partial brief drafts, manage requirements and complete discovery', function () {
    $this->actingAs($owner = User::factory()->create())->post('/projects', ['name' => 'Discovery']);
    $project = $owner->projects()->sole();
    $url = "/projects/{$project->id}";
    $draft = ['problem_statement' => 'Manual tracking', 'objectives' => null, 'target_users' => null, 'scope' => null];

    $this->from($url)->put("$url/brief", $draft)->assertRedirect($url);
    $this->post("$url/stages/1/complete")->assertSessionHasErrors('completion');
    $this->assertDatabaseHas('project_briefs', $draft + ['project_id' => $project->id]);

    $brief = array_merge($draft, ['objectives' => 'Reduce processing time', 'target_users' => 'Staff', 'scope' => 'Internal queue']);
    $this->put("$url/brief", $brief)->assertValid();
    $this->assertDatabaseCount('project_briefs', 1);
    $this->post("$url/stages/1/complete")->assertSessionHasErrors('completion');

    $this->post("$url/requirements", ['type' => 'invalid', 'description' => ''])->assertSessionHasErrors(['type', 'description']);
    $this->post("$url/requirements", ['type' => 'functional', 'description' => 'Show pending records'])->assertValid();
    $this->post("$url/requirements", ['type' => 'non_functional', 'description' => 'Temporary'])->assertValid();
    $requirement = $project->requirements()->where('type', 'functional')->sole();
    $temporary = $project->requirements()->where('type', 'non_functional')->sole();
    $this->patch("$url/requirements/{$requirement->id}", ['type' => 'functional', 'description' => 'Show the assigned records'])->assertValid();
    $this->delete("$url/requirements/{$temporary->id}")->assertRedirect($url);

    $this->post("$url/stages/1/complete")->assertRedirect($url);
    $this->get($url)->assertInertia(fn (Assert $page) => $page->component('projects/Show')
        ->where('brief.scope', 'Internal queue')
        ->has('requirements', 1)
        ->where('requirements.0.description', 'Show the assigned records')
        ->where('completedStages', [1])
        ->where('project.current_stage', 2));

    $this->put("$url/brief", $draft)->assertConflict();
    $this->post("$url/requirements", ['type' => 'business_rule', 'description' => 'Blocked'])->assertConflict();
    $this->patch("$url/requirements/{$requirement->id}", ['type' => 'functional', 'description' => 'Blocked'])->assertConflict();
    $this->delete("$url/requirements/{$requirement->id}")->assertConflict();
    $this->post("$url/stages/1/complete")->assertConflict();
    expect($project->fresh()->current_stage)->toBe(ProjectStageNumber::ProjectPlanning);
});

test('discovery writes respect ownership, requirement scope and archived projects', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($owner)->post('/projects', ['name' => 'Owned']);
    $project = $owner->projects()->sole();
    $foreignRequirement = $other->projects()->create(['name' => 'Other'])->requirements()
        ->create(['type' => 'functional', 'description' => 'Private']);
    $url = "/projects/{$project->id}";

    $this->actingAs($other)->put("$url/brief")->assertNotFound();
    $this->post("$url/requirements")->assertNotFound();
    $this->post("$url/stages/1/complete")->assertNotFound();

    $this->actingAs($owner)->patch("$url/requirements/{$foreignRequirement->id}")->assertNotFound();
    $this->delete("$url/requirements/{$foreignRequirement->id}")->assertNotFound();

    $requirement = $project->requirements()->create(['type' => 'business_rule', 'description' => 'Keep this']);
    $project->update(['archived_at' => now()]);
    $this->put("$url/brief")->assertConflict();
    $this->post("$url/requirements")->assertConflict();
    $this->patch("$url/requirements/{$requirement->id}")->assertConflict();
    $this->delete("$url/requirements/{$requirement->id}")->assertConflict();
    $this->post("$url/stages/1/complete")->assertConflict();
    $this->get($url)->assertInertia(fn (Assert $page) => $page->where('requirements.0.description', 'Keep this'));
});
