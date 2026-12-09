<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

final readonly class Maker
{
    public function __construct(
        public string $name,
        public string $country = 'VN',
    ) {}
}
