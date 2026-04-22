<?php

namespace App\Http\Enums\Task;

enum Status: int {
    case NotDone = 0;
    case Done = 1;

    public function label(): string 
    {
        return match($this) {
            self::NotDone => 'Не сделано',
            self::Done => 'Сделано',
        };
    }

    public static function values(): array 
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
