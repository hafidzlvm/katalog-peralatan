<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentValidationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_duplicate_code_is_rejected_and_not_saved(): void
    {
        $existing = Equipment::factory()->create();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/equipment', [
                'code' => $existing->code,
                'name' => 'Meja Rapat',
                'category_id' => $existing->category_id,
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('code');

        $this->assertDatabaseMissing('equipment', ['name' => 'Meja Rapat']);
        $this->assertSame(1, Equipment::where('code', $existing->code)->count());
    }

    public function test_update_without_changing_code_succeeds(): void
    {
        $equipment = Equipment::factory()->create(['code' => 'EQ-0001']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/equipment/{$equipment->id}", [
                'code' => 'EQ-0001',
                'name' => 'Kursi Ergonomis',
                'category_id' => $equipment->category_id,
                'status' => 'nonaktif',
            ])
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'code' => 'EQ-0001',
            'name' => 'Kursi Ergonomis',
            'status' => 'nonaktif',
        ]);
    }

    public function test_update_to_a_code_used_by_another_row_is_rejected(): void
    {
        $a = Equipment::factory()->create();
        $b = Equipment::factory()->create();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/equipment/{$b->id}", [
                'code' => $a->code,
                'name' => $b->name,
                'category_id' => $b->category_id,
                'status' => $b->status,
            ])
            ->assertSessionHasErrors('code');

        $this->assertDatabaseHas('equipment', ['id' => $b->id, 'code' => $b->code]);
    }

    public function test_admin_can_create_read_update_and_delete(): void
    {
        $equipment = Equipment::factory()->create();
        $admin = $this->admin();

        // Create
        $this->actingAs($admin)
            ->post('/equipment', [
                'code' => 'EQ-CRUD',
                'name' => 'Proyektor',
                'category_id' => $equipment->category_id,
                'status' => 'aktif',
            ])
            ->assertRedirect(route('equipment.index'));
        $this->assertDatabaseHas('equipment', ['code' => 'EQ-CRUD']);

        // Read — halaman daftar memuat data via endpoint JSON ini
        $this->actingAs($admin)->get('/equipment')->assertOk();
        $this->actingAs($admin)->getJson('/api/equipment')->assertOk()->assertSee('EQ-CRUD');

        // Update
        $id = Equipment::where('code', 'EQ-CRUD')->value('id');
        $this->actingAs($admin)
            ->put("/equipment/{$id}", [
                'code' => 'EQ-CRUD',
                'name' => 'Proyektor HD',
                'category_id' => $equipment->category_id,
                'status' => 'nonaktif',
            ])
            ->assertRedirect(route('equipment.index'));
        $this->assertDatabaseHas('equipment', ['id' => $id, 'name' => 'Proyektor HD']);

        // Delete
        $this->actingAs($admin)->delete("/equipment/{$id}")->assertRedirect(route('equipment.index'));
        $this->assertDatabaseMissing('equipment', ['id' => $id]);
    }

    public function test_equipment_api_requires_authentication(): void
    {
        $this->getJson('/api/equipment')->assertStatus(401);

        Equipment::factory()->count(2)->create();

        $this->actingAs($this->admin())
            ->getJson('/api/equipment')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }
}
