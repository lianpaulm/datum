<?php

use App\Models\ProjectStage;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('projects require a signed-in owner', function () {
    $this->get('/projects')->assertRedirect('/login');
    $this->get('/dashboard')->assertRedirect('/login');
});

test('the dashboard redirects to the owner’s empty projects listing', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/dashboard')->assertRedirect('/projects');
    $this->get('/projects')->assertInertia(fn (Assert $page) => $page->component('projects/Index')->has('projects', 0));
});

test('the list scopes records and derives progress from valid stage resolutions', function () {
    $owner = User::factory()->create();
    User::factory()->create()->projects()->create(['name' => 'Private to another owner']);
    $project = $owner->projects()->create(['name' => 'Workflow']);
    $this->actingAs($owner);

    foreach (range(1, 9) as $stage) {
        $project->stages()->create([
            'stage' => $stage,
            'completed_at' => in_array($stage, [2, 6, 7]) ? now() : null,
            'skipped_at' => in_array($stage, [2, 6, 7]) ? null : now(),
        ]);
    }

    $this->get('/projects')->assertInertia(fn (Assert $page) => $page
        ->has('projects', 1)->where('projects.0.id', $project->id)
        ->where('projects.0.status', 'in-progress')->where('projects.0.progress', 89));

    $project->stages()->where('stage', 1)->update(['skipped_at' => null, 'completed_at' => now()]);
    $this->get('/projects')->assertInertia(fn (Assert $page) => $page
        ->where('projects.0.status', 'completed')->where('projects.0.progress', 100));

    $project->update(['archived_at' => now()]);
    $this->get('/projects')->assertInertia(fn (Assert $page) => $page
        ->where('projects.0.status', 'archived')->where('projects.0.progress', 100));
});

test('a guest cannot create a project', function () {
    $this->post('/projects', ['name' => 'First project'])->assertRedirect('/login');
    $this->assertDatabaseCount('projects', 0);
});

test('creation assigns the signed-in owner and initializes all nine unresolved stages', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($owner)->post('/projects', [
        'name' => 'Release planner',
        'description' => 'Coordinate releases.',
        'icon' => 'calendar',
        'owner_id' => $other->id,
        'current_stage' => 9,
    ])->assertRedirect(route('projects.index'));

    $project = $owner->projects()->sole();
    expect($project->name)->toBe('Release planner')
        ->and($project->description)->toBe('Coordinate releases.')
        ->and($project->icon)->toBe('calendar')
        ->and($project->current_stage->value)->toBe(1)
        ->and($project->stages()->orderBy('stage')->toBase()->pluck('stage')->all())->toBe(range(1, 9))
        ->and($project->stages()->whereNull('completed_at')->whereNull('skipped_at')->count())->toBe(9);

    $this->post('/projects', ['name' => 'Release planner'])->assertRedirect(route('projects.index'));
    $this->assertDatabaseHas('projects', ['name' => 'Release planner', 'description' => null, 'icon' => null]);
});

test('invalid creation input returns field errors without creating records', function () {
    $this->actingAs(User::factory()->create())->from('/projects')->post('/projects', [
        'name' => '  ', 'icon' => 'unknown-icon', 'description' => ['invalid'],
    ])->assertRedirect('/projects')->assertSessionHasErrors(['name', 'description', 'icon']);
    $this->assertDatabaseCount('projects', 0);
    $this->assertDatabaseCount('project_stages', 0);
});

test('stage creation failure rolls back the whole project', function () {
    ProjectStage::creating(function (ProjectStage $stage) {
        if ($stage->stage->value === 3) {
            throw new RuntimeException('Stage write failed');
        }
    });

    $this->actingAs(User::factory()->create())->post('/projects', ['name' => 'Atomic'])->assertServerError();
    $this->assertDatabaseCount('projects', 0);
    $this->assertDatabaseCount('project_stages', 0);
});

test('owners can open and edit their project without changing ownership or workflow state', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $project = $owner->projects()->create(['name' => 'Original']);

    $this->actingAs($other)->get("/projects/{$project->id}")->assertNotFound();
    $this->put("/projects/{$project->id}", ['name' => 'Stolen'])->assertNotFound();

    $this->actingAs($owner)->get("/projects/{$project->id}")->assertInertia(fn (Assert $page) => $page
        ->component('projects/Show')->where('project.name', 'Original'));
    $this->put("/projects/{$project->id}", ['name' => 'Updated', 'icon' => 'calendar', 'owner_id' => $other->id, 'current_stage' => 9])
        ->assertRedirect();
    expect($project->fresh()->name)->toBe('Updated')
        ->and($project->fresh()->owner_id)->toBe($owner->id)
        ->and($project->fresh()->current_stage->value)->toBe(1);
});

test('only owners can archive and restore, and only archived projects can be deleted', function () {
    $owner = User::factory()->create();
    $project = $owner->projects()->create(['name' => 'Keep']);
    $other = User::factory()->create();

    $this->actingAs($other)->patch("/projects/{$project->id}/archive")->assertNotFound();
    $this->delete("/projects/{$project->id}")->assertNotFound();
    $this->actingAs($owner)->delete("/projects/{$project->id}")->assertStatus(409);
    $this->patch("/projects/{$project->id}/restore")->assertStatus(409);
    $this->patch("/projects/{$project->id}/archive")->assertRedirect();
    expect($project->fresh()->archived_at)->not->toBeNull();
    $this->patch("/projects/{$project->id}/archive")->assertStatus(409);
    $this->patch("/projects/{$project->id}/restore")->assertRedirect();
    expect($project->fresh()->archived_at)->toBeNull();
    $this->patch("/projects/{$project->id}/archive")->assertRedirect();
    $this->delete("/projects/{$project->id}")->assertRedirect(route('projects.index'));
    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});


test('workspace access requires authentication and supports archived owner projects', function () {
    $owner = User::factory()->create();
    $project = $owner->projects()->create(['name' => 'Archived workspace', 'archived_at' => now()]);

    $this->get("/projects/{$project->id}")->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get("/projects/{$project->id}")->assertNotFound();
    $this->actingAs($owner)->get("/projects/{$project->id}")->assertInertia(fn (Assert $page) => $page
        ->component('projects/Show')
        ->where('project.id', $project->id)
        ->where('project.current_stage', 1)
        ->where('project.archived_at', fn ($value) => $value !== null));
});
