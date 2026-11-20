<?php

namespace App\Admin\FootballManagment\DTOs;


readonly class GetPhaseFilterDTO
{
    public function __construct(
        public ?int $tournamentId = null,
        public ?string $name = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            tournamentId: !empty($data['tournamentId']) ? (int) $data['tournamentId'] : null,
            name: !empty($data['name']) ? trim((string) $data['name']) : null,
        );
    }
}
