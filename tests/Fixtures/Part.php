<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

final readonly class Part
{
    public function __construct(
        public string $sku,
        public int $quantity = 1,
    ) {}
}
