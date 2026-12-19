<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->create(['email' => config('portfolio.owner_email')]);
    }

    public function test_public_portfolio_shows_saved_projects()
    {
        Project::factory()->create(['title' => 'PrintShop POS Pro']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PrintShop POS Pro');
    }

    public function test_guests_are_sent_to_the_login_page()
    {
        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->post(route('projects.store'), ['title' => 'Nope'])->assertRedirect(route('login'));

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_non_owners_are_denied()
    {
        $visitor = User::factory()->create(['email' => 'visitor@example.com']);
        $project = Project::factory()->create();

        $this->actingAs($visitor)->get(route('projects.index'))->assertForbidden();
        $this->actingAs($visitor)->post(route('projects.store'), ['title' => 'Nope'])->assertForbidden();
        $this->actingAs($visitor)->put(route('projects.update', $project), ['title' => 'Nope'])->assertForbidden();
        $this->actingAs($visitor)->delete(route('projects.destroy', $project))->assertForbidden();

        $this->assertDatabaseCount('projects', 1);
    }

    public function test_owner_can_open_manage_projects()
    {
        $this->actingAs($this->owner())
            ->get(route('projects.index'))
            ->assertOk();
    }

    public function test_owner_can_add_a_project()
    {
        $this->actingAs($this->owner())
            ->post(route('projects.store'), [
                'title' => 'ReviewerHub',
                'description' => 'Study site for reviewers.',
                'category' => 'Web App',
                'project_url' => 'https://example.com',
            ])
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', ['title' => 'ReviewerHub', 'category' => 'Web App']);
    }

    public function test_owner_can_edit_a_project()
    {
        $project = Project::factory()->create(['title' => 'Old title']);

        $this->actingAs($this->owner())
            ->put(route('projects.update', $project), ['title' => 'New title'])
            ->assertRedirect(route('projects.index'));

        $this->assertSame('New title', $project->fresh()->title);
    }

    public function test_owner_can_delete_a_project()
    {
        $project = Project::factory()->create();

        $this->actingAs($this->owner())
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertModelMissing($project);
    }

    public function test_a_project_without_a_title_is_not_saved()
    {
        $this->actingAs($this->owner())
            ->post(route('projects.store'), ['title' => '', 'description' => 'No title'])
            ->assertSessionHasErrors(['title' => 'Please give your project a title.']);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_url_must_be_a_real_url()
    {
        $this->actingAs($this->owner())
            ->post(route('projects.store'), ['title' => 'Bad link', 'project_url' => 'not a link'])
            ->assertSessionHasErrors('project_url');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_unverified_non_owners_get_403()
    {
        $visitor = User::factory()->unverified()->create(['email' => 'new@example.com']);

        $this->actingAs($visitor)->get(route('projects.index'))->assertForbidden();
    }

    public function test_project_url_must_be_http_or_https()
    {
        $this->actingAs($this->owner())
            ->post(route('projects.store'), ['title' => 'FTP link', 'project_url' => 'ftp://example.com'])
            ->assertSessionHasErrors('project_url');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_nobody_is_owner_when_owner_email_is_not_set()
    {
        config(['portfolio.owner_email' => null]);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('projects.index'))->assertForbidden();
    }
}
