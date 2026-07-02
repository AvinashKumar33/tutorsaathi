<?php

namespace App\Enums;

enum DocumentType: string
{
    case IdProof = 'id_proof';
    case Qualification = 'qualification';
    case Experience = 'experience';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::IdProof => 'ID Proof',
            self::Qualification => 'Qualification Certificate',
            self::Experience => 'Experience Proof',
            self::Other => 'Other',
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
