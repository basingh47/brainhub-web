<?php

namespace App\Support;

use Carbon\CarbonImmutable;

// One week, Monday to Sunday. "Today" is the date in India, not UTC
class Week
{
    public readonly CarbonImmutable $today;

    public readonly CarbonImmutable $monday;

    public readonly CarbonImmutable $sunday;

    // Any date in the week works. No date, a wrong date or a future week gives the current week
    public function __construct(mixed $date = null)
    {
        $this->today = CarbonImmutable::parse(now(config('app.display_timezone'))->toDateString());

        $day = is_string($date) && CarbonImmutable::hasFormat($date, 'Y-m-d')
            ? CarbonImmutable::parse($date)->min($this->today)
            : $this->today;

        $this->monday = $day->startOfWeek(CarbonImmutable::MONDAY);
        $this->sunday = $this->monday->addDays(6);
    }

    public function isCurrent(): bool
    {
        return $this->today->betweenIncluded($this->monday, $this->sunday);
    }

    // Only today and yesterday: one day to correct a forgotten tick. On Monday, yesterday is in the old week
    public function isOpen(CarbonImmutable $day): bool
    {
        return $day->betweenIncluded($this->today->subDay(), $this->today);
    }

    /**
     * @return list<CarbonImmutable>
     */
    public function days(): array
    {
        return array_map(fn (int $number) => $this->monday->addDays($number), range(0, 6));
    }
}
