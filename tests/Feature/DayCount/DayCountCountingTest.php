<?php

namespace Tests\Feature\DayCount;

use App\Models\DayCount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayCountCountingTest extends TestCase
{
    use RefreshDatabase;

    // Runs before every test: "today" is always 30 December 2026
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-30 12:00:00');
    }

    public function test_it_counts_the_days_left(): void
    {
        $dayCount = DayCount::factory()->create(['type' => 'left', 'date' => '2027-02-05']);

        $this->assertSame(37, $dayCount->days);
    }

    public function test_it_counts_the_days_since(): void
    {
        $dayCount = DayCount::factory()->create(['type' => 'since', 'date' => '2026-12-20']);

        $this->assertSame(10, $dayCount->days);
    }

    public function test_today_is_zero_days(): void
    {
        $dayCount = DayCount::factory()->create(['date' => '2026-12-30']);

        $this->assertSame(0, $dayCount->days);
        $this->assertSame(['day' => 0], $dayCount->countParts());
    }

    public function test_a_passed_date_is_less_than_zero(): void
    {
        $dayCount = DayCount::factory()->create(['date' => '2026-12-25']);

        $this->assertSame(-5, $dayCount->days);
        $this->assertSame(['day' => 5], $dayCount->countParts());
    }

    public function test_yearly_date_moves_to_the_next_time_it_comes(): void
    {
        // 29 December was yesterday, so the next one is in 2027
        $yesterday = DayCount::factory()->create(['date' => '1990-12-29', 'repeats_yearly' => true]);
        $today = DayCount::factory()->create(['date' => '1990-12-30', 'repeats_yearly' => true]);
        $tomorrow = DayCount::factory()->create(['date' => '1990-12-31', 'repeats_yearly' => true]);

        $this->assertSame('2027-12-29', $yesterday->next_date->toDateString());
        $this->assertSame('2026-12-30', $today->next_date->toDateString());
        $this->assertSame('2026-12-31', $tomorrow->next_date->toDateString());
    }

    public function test_yearly_date_in_the_future_starts_at_its_first_date(): void
    {
        // A wedding in 2028: not 1 May 2027
        $dayCount = DayCount::factory()->create(['date' => '2028-05-01', 'repeats_yearly' => true]);

        $this->assertSame('2028-05-01', $dayCount->next_date->toDateString());

        // After the wedding it moves to the next year
        $this->travelTo('2028-05-02 12:00:00');
        $this->assertSame('2029-05-01', $dayCount->next_date->toDateString());
    }

    public function test_29_february_becomes_28_february_in_other_years(): void
    {
        $dayCount = DayCount::factory()->create(['date' => '2024-02-29', 'repeats_yearly' => true]);

        $this->assertSame('2027-02-28', $dayCount->next_date->toDateString());

        // 2028 has a 29 February
        $this->travelTo('2028-01-01 12:00:00');
        $this->assertSame('2028-02-29', $dayCount->next_date->toDateString());
    }

    public function test_it_shows_the_count_in_the_chosen_format(): void
    {
        // 1 year, 1 month and 6 days from today
        $dayCount = DayCount::factory()->create(['date' => '2028-02-05']);

        $dayCount->format = 'days';
        $this->assertSame(['day' => 402], $dayCount->countParts());

        $dayCount->format = 'weeks';
        $this->assertSame(['week' => 57, 'day' => 3], $dayCount->countParts());

        $dayCount->format = 'months';
        $this->assertSame(['month' => 13, 'day' => 6], $dayCount->countParts());

        $dayCount->format = 'years';
        $this->assertSame(['year' => 1, 'month' => 1, 'day' => 6], $dayCount->countParts());
    }

    public function test_zeros_are_left_out(): void
    {
        $dayCount = DayCount::factory()->create(['date' => '2027-01-06', 'format' => 'weeks']);

        // "1 week", not "1 week 0 days"
        $this->assertSame(['week' => 1], $dayCount->countParts());
    }

    public function test_today_is_the_date_in_india(): void
    {
        // 20:00 in UTC is already 01:30 on 31 December in India
        $this->travelTo('2026-12-30 20:00:00');

        $dayCount = DayCount::factory()->create(['date' => '2026-12-31']);

        $this->assertSame(0, $dayCount->days);
    }
}
