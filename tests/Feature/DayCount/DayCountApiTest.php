<?php

namespace Tests\Feature\DayCount;

use App\Models\DayCount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayCountApiTest extends TestCase
{
    use RefreshDatabase;

    // Runs before every test: "today" is always 30 December 2026
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-30 12:00:00');
    }

    public function test_user_can_add_a_date(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/day-counts', $this->jsonData());

        // The answer also has the calculated count
        $response->assertCreated();
        $response->assertJsonPath('data.name', 'Goa trip');
        $response->assertJsonPath('data.days', 37);
        $response->assertJsonPath('data.count_parts', ['month' => 1, 'day' => 6]);
        $this->assertDatabaseHas('day_counts', ['name' => 'Goa trip', 'user_id' => $user->id]);
    }

    public function test_name_type_format_and_date_are_required(): void
    {
        $response = $this->actingAs(User::factory()->create(), 'sanctum')->postJson('/api/day-counts', []);

        $response->assertJsonValidationErrors(['name', 'type', 'format', 'date']);
        $this->assertDatabaseCount('day_counts', 0);
    }

    public function test_user_gets_only_their_own_dates(): void
    {
        $user = User::factory()->create();
        DayCount::factory()->for($user)->create(['name' => 'My trip']);
        DayCount::factory()->for(User::factory())->create(['name' => 'Secret trip']);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/day-counts');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'My trip');
    }

    public function test_user_can_edit_a_date(): void
    {
        $user = User::factory()->create();
        $dayCount = DayCount::factory()->for($user)->create(['name' => 'Old name']);

        $response = $this->actingAs($user, 'sanctum')
            ->patchJson("/api/day-counts/{$dayCount->id}", $this->jsonData(['name' => 'New name']));

        $response->assertOk();
        $response->assertJsonPath('data.name', 'New name');
        $this->assertDatabaseHas('day_counts', ['id' => $dayCount->id, 'name' => 'New name']);
    }

    public function test_user_can_delete_a_date(): void
    {
        $user = User::factory()->create();
        $dayCount = DayCount::factory()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/day-counts/{$dayCount->id}");

        $response->assertNoContent();
        $this->assertSoftDeleted($dayCount);
    }

    public function test_user_cannot_edit_another_users_date(): void
    {
        $dayCount = DayCount::factory()->for(User::factory())->create(['name' => 'Old name']);

        $response = $this->actingAs(User::factory()->create(), 'sanctum')
            ->patchJson("/api/day-counts/{$dayCount->id}", $this->jsonData(['name' => 'New name']));

        $response->assertForbidden();
        $this->assertDatabaseHas('day_counts', ['id' => $dayCount->id, 'name' => 'Old name']);
    }

    public function test_user_cannot_delete_another_users_date(): void
    {
        $dayCount = DayCount::factory()->for(User::factory())->create();

        $response = $this->actingAs(User::factory()->create(), 'sanctum')
            ->deleteJson("/api/day-counts/{$dayCount->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($dayCount);
    }

    public function test_guest_gets_401(): void
    {
        $this->getJson('/api/day-counts')->assertUnauthorized();
    }

    /**
     * Correct data. Pass only the fields you want to change.
     *
     * @param  array<string, string>  $changes
     * @return array<string, string>
     */
    private function jsonData(array $changes = []): array
    {
        return [
            'name' => 'Goa trip',
            'emoji' => '✈️',
            'type' => 'left',
            'format' => 'months',
            'date' => '2027-02-05',
            ...$changes,
        ];
    }
}
