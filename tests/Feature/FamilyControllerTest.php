<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_family_list_renders_existing_families(): void
    {
        $family = Family::create(['family' => 'Bebidas']);

        $this->actingAs(User::factory()->create())
            ->get(route('family.all'))
            ->assertOk()
            ->assertViewIs('backend.family.family_all')
            ->assertSeeText($family->family);
    }

    public function test_family_add_and_edit_forms_render(): void
    {
        $family = Family::create(['family' => 'Bebidas']);

        $this->actingAs(User::factory()->create())
            ->get(route('family.add'))
            ->assertOk()
            ->assertViewIs('backend.family.family_add');

        $this->actingAs(User::factory()->create())
            ->get(route('family.edit', $family->id))
            ->assertOk()
            ->assertViewIs('backend.family.family_edit')
            ->assertSee('value="'.$family->family.'"', false);
    }

    public function test_family_store_creates_a_family(): void
    {
        $this->post(route('family.store'), ['family' => 'Bebidas'])
            ->assertRedirect(route('family.all'));

        $this->assertDatabaseHas('Family', ['family' => 'Bebidas']);
    }

    public function test_family_store_rejects_a_duplicate_name(): void
    {
        Family::create(['family' => 'Bebidas']);

        $this->post(route('family.store'), ['family' => 'Bebidas'])
            ->assertSessionHasErrors('family');

        $this->assertDatabaseCount('Family', 1);
    }

    public function test_family_update_changes_the_name(): void
    {
        $family = Family::create(['family' => 'Bebidas']);

        $this->post(route('family.update'), [
            'id' => $family->id,
            'family' => 'Mercearia',
        ])->assertRedirect(route('family.all'));

        $this->assertDatabaseHas('Family', [
            'id' => $family->id,
            'family' => 'Mercearia',
        ]);
    }

    public function test_family_delete_removes_the_record(): void
    {
        $family = Family::create(['family' => 'Bebidas']);

        $this->get(route('family.delete', $family->id))
            ->assertRedirect(route('family.all'));

        $this->assertDatabaseMissing('Family', ['id' => $family->id]);
    }
}
