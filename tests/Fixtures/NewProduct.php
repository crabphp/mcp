<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Validation\ListOf;

/**
 * An input with an object and a list of objects inside it.
 */
final readonly class NewProduct
{
    /**
     * @param list<Part> $parts
     */
    public function __construct(
        public string $name,
        public Maker $maker,
        #[ListOf(Part::class)]
        public array $parts = [],
        public ?string $note = null,
    ) {}
}
