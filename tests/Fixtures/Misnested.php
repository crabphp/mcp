<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Mcp\Tool;

/**
 * Describes a field its argument does not have.
 */
#[Tool('misnested', 'Adds a product.', arguments: ['maker.city' => 'Where it is made.'])]
final readonly class Misnested
{
    public function handle(NewProduct $input): string
    {
        return $input->name;
    }
}
