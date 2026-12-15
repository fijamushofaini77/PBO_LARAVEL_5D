<?php

namespace Tests\Feature;

use App\Models\Medication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicationStatusRadioTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Sangobion',
            'type' => 'supplement',
            'dosage' => '1 kapsul',
            'is_active' => '1',
        ], $override);
    }

    public function test_status_is_required(): void
    {
        $payload = $this->payload();
        unset($payload['is_active']);

        $this->actingAs(User::factory()->create())
            ->post(route('medications.store'), $payload)
            ->assertSessionHasErrors('is_active');
    }

    public function test_status_zero_is_stored_as_inactive(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('medications.store'), $this->payload(['is_active' => '0']))
            ->assertRedirect(route('medications.index'));

        $this->assertFalse(Medication::first()->is_active);
    }

    public function test_edit_form_preselects_the_stored_status(): void
    {
        $user = User::factory()->create();
        $medication = Medication::factory()->create(['user_id' => $user->id, 'is_active' => false]);

        $html = $this->actingAs($user)->get(route('medications.edit', $medication))->getContent();

        $this->assertMatchesRegularExpression('/name="is_active" value="0"[^>]*checked/', $html);
    }
}
