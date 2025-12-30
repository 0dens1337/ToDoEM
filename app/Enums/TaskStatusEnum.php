<?php

namespace App\Enums;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

enum TaskStatusEnum: int
{
    case IN_PROGRESS = 1;
    case COMPLETED = 2;
    case CANCELLED = 3;

    public function name(): string
    {
        return match ($this) {
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public static function list(): Collection
    {
        return collect(self::cases())->mapWithKeys(function ($status) {
            return [$status->value => $status->name()];
        });
    }

    public static function statusName(int $statusValue): ?string
    {
        $arr = self::list()->toArray();

        return Arr::get($arr, $statusValue, 'Unknown Role');
    }


}
