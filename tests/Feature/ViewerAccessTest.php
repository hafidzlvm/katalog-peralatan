<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewerAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_equipment_api_json(): void
    {
        $this->getJson('/api/equipment')->assertStatus(401);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/equipment')->assertRedirect('/login');
    }

    public function test_viewer_can_view_list_but_has_no_actions(): void
    {
        $viewer = User::factory()->create(['role' => User::ROLE_VIEWER]);

        $this->actingAs($viewer)
            ->get('/equipment')
            ->assertOk()
            ->assertDontSee('Tambah Peralatan');
    }

    public function test_viewer_is_denied_update_via_backend(): void
    {
        $viewer = User::factory()->create(['role' => User::ROLE_VIEWER]);
        $equipment = Equipment::factory()->create();

        $this->actingAs($viewer)
            ->put("/equipment/{$equipment->id}", [
                'code' => 'EQ-BARU',
                'name' => 'Nama Diubah Viewer',
                'category_id' => $equipment->category_id,
                'status' => 'aktif',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'code' => $equipment->code,
            'name' => $equipment->name,
        ]);
    }

    public function test_viewer_is_denied_delete_via_backend(): void
    {
        $viewer = User::factory()->create(['role' => User::ROLE_VIEWER]);
        $equipment = Equipment::factory()->create();

        $this->actingAs($viewer)->delete("/equipment/{$equipment->id}")->assertForbidden();

        $this->assertDatabaseHas('equipment', ['id' => $equipment->id]);
    }

    public function test_viewer_is_denied_create_via_backend(): void
    {
        $viewer = User::factory()->create(['role' => User::ROLE_VIEWER]);
        $equipment = Equipment::factory()->create();

        $this->actingAs($viewer)
            ->post('/equipment', [
                'code' => 'EQ-NEW1',
                'name' => 'Peralatan Baru',
                'category_id' => $equipment->category_id,
                'status' => 'aktif',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('equipment', ['code' => 'EQ-NEW1']);
    }
}
