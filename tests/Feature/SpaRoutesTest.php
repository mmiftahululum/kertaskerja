<?php

namespace Tests\Feature;

use App\Models\ChildStatus;
use App\Models\HeadStatus;
use App\Models\Karyawan;
use App\Models\MasterApp;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SpaRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_inertia_components(): void
    {
        $head = HeadStatus::create(['head_status_name' => 'Development']);
        $child = ChildStatus::create([
            'head_status_id' => $head->id,
            'status_name' => 'In Progress',
            'status_code' => 'WIP',
            'status_color' => '#3b82f6',
        ]);
        $task = Task::create([
            'title' => 'Public Sample Task',
            'head_status_id' => $head->id,
            'current_status_id' => $child->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Welcome'));

        $this->get(route('public.tasks.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Public/Tasks/Index'));

        $this->get(route('public.tasks.view', $task->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Public/Tasks/View'));
    }

    public function test_authenticated_spa_pages_render_inertia_components(): void
    {
        $user = User::factory()->create();
        $karyawan = Karyawan::create([
            'nama_karyawan' => 'Test Karyawan',
            'nickname' => 'TK',
            'email' => $user->email,
            'username_git' => 'testgit',
        ]);
        $app = MasterApp::create([
            'nama_apps' => 'App Demo',
            'gitaws' => 'git/demo',
            'domain_url_prod' => 'https://prod.example.com',
            'domain_url_dev' => 'https://dev.example.com',
            'username_login_dev' => 'admin',
            'password_login_dev' => 'secret',
            'db_IP_port_dev' => '127.0.0.1:3306',
            'db_name' => 'demo_db',
            'db_username' => 'dbuser',
            'db_password' => 'dbpass',
        ]);
        $head = HeadStatus::create(['head_status_name' => 'Dev']);
        $child = ChildStatus::create([
            'head_status_id' => $head->id,
            'status_name' => 'Open',
            'status_code' => 'OPEN',
            'status_color' => '#10b981',
        ]);
        $task = Task::create([
            'title' => 'Internal Task',
            'head_status_id' => $head->id,
            'current_status_id' => $child->id,
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Dashboard'));

        $this->actingAs($user)->get(route('masterapps.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('MasterApps/Index'));

        $this->actingAs($user)->get(route('masterapps.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('MasterApps/Form'));

        $this->actingAs($user)->get(route('masterapps.edit', $app->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('MasterApps/Form'));

        $this->actingAs($user)->get(route('head-statuses.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('HeadStatus/Index'));

        $this->actingAs($user)->get(route('child-statuses.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('ChildStatus/Index'));

        $this->actingAs($user)->get(route('karyawans'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Karyawans/Index'));

        $this->actingAs($user)->get(route('karyawans.show', $karyawan->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Karyawans/Show'));

        $this->actingAs($user)->get(route('activity-logs.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Logs/Index'));

        $this->actingAs($user)->get(route('todos.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Todos/Index'));

        $this->actingAs($user)->get(route('timesheets.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Timesheets/Index'));

        $this->actingAs($user)->get(route('timesheets.mine'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Timesheets/Mine'));

        $this->actingAs($user)->get(route('timesheets.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Timesheets/Create'));

        $this->actingAs($user)->get(route('tasks.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Tasks/Index'));

        $this->actingAs($user)->get(route('tasks.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Tasks/Create'));

        $this->actingAs($user)->get(route('tasks.edit', $task->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Tasks/Edit'));

        $this->actingAs($user)->get(route('tasks.view', $task->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Tasks/View'));
    }

    public function test_deleting_task_cascades_to_all_descendant_children(): void
    {
        $user = User::factory()->create();
        $head = HeadStatus::create(['head_status_name' => 'Dev']);
        $childStatus = ChildStatus::create([
            'head_status_id' => $head->id,
            'status_name' => 'Open',
            'status_code' => 'OPEN',
            'status_color' => '#10b981',
        ]);

        $parent = Task::create([
            'title' => 'Parent Task',
            'head_status_id' => $head->id,
            'current_status_id' => $childStatus->id,
        ]);
        $child = Task::create([
            'title' => 'Child Task',
            'parent_id' => $parent->id,
            'head_status_id' => $head->id,
            'current_status_id' => $childStatus->id,
        ]);
        $grandchild = Task::create([
            'title' => 'Grandchild Task',
            'parent_id' => $child->id,
            'head_status_id' => $head->id,
            'current_status_id' => $childStatus->id,
        ]);
        $unrelated = Task::create([
            'title' => 'Unrelated Task',
            'head_status_id' => $head->id,
            'current_status_id' => $childStatus->id,
        ]);

        $this->actingAs($user)->get(route('tasks.edit', $parent->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Tasks/Edit')
                ->where('childrenCount', 2)
            );

        $response = $this->actingAs($user)->delete(route('tasks.destroy', $parent->id), [
            '_redirect_params' => '?filter_mytask=1',
        ]);

        $response->assertRedirect(route('tasks.index') . '?filter_mytask=1');

        $this->assertDatabaseMissing('tasks', ['id' => $parent->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $child->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $grandchild->id]);
        $this->assertDatabaseHas('tasks', ['id' => $unrelated->id]);
    }
}
