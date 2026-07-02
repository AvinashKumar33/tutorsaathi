<?php

namespace App\Enums;

enum FeeType: string
{
    case Hourly = 'hourly';
    case Monthly = 'monthly';

    public function label(): string
    {
        return match ($this) {
            self::Hourly => 'Per Hour',
            self::Monthly => 'Per Month',
        };
    }

    /**
     * @return array<string, string> value => label, for form selects.
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            fn (array $carry, self $case) => $carry + [$case->value => $case->label()],
            [],
        );
    }
}
