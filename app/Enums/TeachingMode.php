<?php

namespace App\Enums;

enum TeachingMode: string
{
    case Home = 'home';
    case Online = 'online';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Home => 'Home Tuition',
            self::Online => 'Online Tuition',
            self::Both => 'Home & Online',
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
