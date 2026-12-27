<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_forbidden_on_all_user_management_routes(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create([
            'name' => 'Pengguna Sasaran',
            'email' => 'sasaran@example.test',
        ]);

        $this->actingAs($editor);

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_EDITOR,
        ])->assertForbidden();
        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $target), [
            'name' => 'Nama Diubah',
            'email' => $target->email,
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();
        $this->delete(route('admin.users.destroy', $target))->assertForbidden();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Pengguna Sasaran',
            'role' => User::ROLE_EDITOR,
        ]);
    }
}
