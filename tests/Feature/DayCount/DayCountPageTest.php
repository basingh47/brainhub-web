<?php

namespace Tests\Feature\DayCount;

use App\Models\DayCount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayCountPageTest extends TestCase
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

        $response = $this->actingAs($user)->post('/day-count', $this->formData());

        $response->assertRedirect('/day-count');
        $response->assertSessionHas('success', 'Date added.');
        $this->assertDatabaseHas('day_counts', ['name' => 'Goa trip', 'format' => 'months', 'user_id' => $user->id]);
    }

    public function test_name_type_format_and_date_are_required(): void
    {
        $response = $this->actingAs(User::factory()->create())->post('/day-count', []);

        $response->assertSessionHasErrors(['name', 'type', 'format', 'date']);
        $this->assertDatabaseCount('day_counts', 0);
    }

    public function test_days_since_cannot_be_in_the_future(): void
    {
        $this->actingAs(User::factory()->create());

        // Tomorrow: error
        $this->post('/day-count', $this->formData(['type' => 'since', 'date' => '2026-12-31']))
            ->assertSessionHasErrors(['date' => '"Days since" needs today or a past date.']);
        $this->assertDatabaseCount('day_counts', 0);

        // Today: allowed
        $this->post('/day-count', $this->formData(['type' => 'since', 'date' => '2026-12-30']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('day_counts', 1);
    }

    public function test_only_days_left_can_repeat_every_year(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/day-count', $this->formData(['name' => 'Birthday', 'repeats_yearly' => '1']));
        $this->post('/day-count', $this->formData([
            'name' => 'Gym', 'type' => 'since', 'date' => '2026-12-01', 'repeats_yearly' => '1',
        ]));

        $this->assertDatabaseHas('day_counts', ['name' => 'Birthday', 'repeats_yearly' => true]);
        $this->assertDatabaseHas('day_counts', ['name' => 'Gym', 'repeats_yearly' => false]);
    }

    public function test_dates_are_shown_in_the_right_group_and_order(): void
    {
        $user = User::factory()->create();
        DayCount::factory()->for($user)->create(['name' => 'Old trip', 'date' => '2026-12-01']);
        DayCount::factory()->for($user)->create(['name' => 'Started gym', 'type' => 'since', 'date' => '2026-12-01']);
        DayCount::factory()->for($user)->create(['name' => 'Far trip', 'date' => '2027-06-01']);
        DayCount::factory()->for($user)->create(['name' => 'Near trip', 'date' => '2027-01-05']);
        DayCount::factory()->for($user)->create(['name' => 'Party', 'date' => '2026-12-30']);

        $response = $this->actingAs($user)->get('/day-count');

        $response->assertOk();
        $response->assertSeeInOrder([
            'Today 🎉', 'Party',
            'Coming up', 'Near trip', 'Far trip',
            'Days since', 'Started gym',
            'Passed (1)', 'Old trip',
        ]);
    }

    public function test_date_in_the_today_banner_can_be_deleted(): void
    {
        $user = User::factory()->create();
        DayCount::factory()->for($user)->create(['name' => 'Party', 'date' => '2026-12-30']);

        $response = $this->actingAs($user)->get('/day-count');

        $response->assertSee('Today 🎉');
        $response->assertSee('Delete: Party');
    }

    public function test_user_sees_only_their_own_dates(): void
    {
        $user = User::factory()->create();
        DayCount::factory()->for($user)->create(['name' => 'My trip']);
        $other = DayCount::factory()->for(User::factory())->create(['name' => 'Secret trip']);

        $this->actingAs($user)->get('/day-count')->assertSee('My trip')->assertDontSee('Secret trip');

        // The edit window does not open for it either
        $this->get("/day-count?edit={$other->id}")->assertOk()->assertDontSee('Secret trip');
    }

    public function test_user_can_edit_a_date(): void
    {
        $user = User::factory()->create();
        $dayCount = DayCount::factory()->for($user)->create(['name' => 'Old name']);

        $response = $this->actingAs($user)->patch("/day-count/{$dayCount->id}", $this->formData(['name' => 'New name']));

        $response->assertRedirect('/day-count');
        $response->assertSessionHas('success', 'Date saved.');
        $this->assertDatabaseHas('day_counts', ['id' => $dayCount->id, 'name' => 'New name']);
    }

    public function test_user_can_delete_a_date(): void
    {
        $user = User::factory()->create();
        $dayCount = DayCount::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete("/day-count/{$dayCount->id}");

        $response->assertRedirect('/day-count');
        $response->assertSessionHas('success', 'Date deleted.');
        $this->assertSoftDeleted($dayCount);
    }

    public function test_user_cannot_edit_another_users_date(): void
    {
        $dayCount = DayCount::factory()->for(User::factory())->create(['name' => 'Old name']);

        $response = $this->actingAs(User::factory()->create())
            ->patch("/day-count/{$dayCount->id}", $this->formData(['name' => 'New name']));

        $response->assertForbidden();
        $this->assertDatabaseHas('day_counts', ['id' => $dayCount->id, 'name' => 'Old name']);
    }

    public function test_user_cannot_delete_another_users_date(): void
    {
        $dayCount = DayCount::factory()->for(User::factory())->create();

        $response = $this->actingAs(User::factory()->create())->delete("/day-count/{$dayCount->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($dayCount);
    }

    public function test_guest_is_sent_to_the_login_page(): void
    {
        $this->get('/day-count')->assertRedirect('/login');
    }

    /**
     * A correctly filled form. Pass only the fields you want to change.
     *
     * @param  array<string, string>  $changes
     * @return array<string, string>
     */
    private function formData(array $changes = []): array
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
