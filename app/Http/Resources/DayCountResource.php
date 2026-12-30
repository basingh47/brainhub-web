<?php

namespace App\Http\Resources;

use App\Models\DayCount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin DayCount */
class DayCountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'emoji' => $this->emoji,
            'date' => $this->date->toDateString(),
            'type' => $this->type,
            'format' => $this->format,
            'repeats_yearly' => $this->repeats_yearly,
            'next_date' => $this->next_date->toDateString(),
            'days' => $this->days,
            'count_parts' => $this->countParts(),
        ];
    }
}
