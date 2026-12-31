<?php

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
