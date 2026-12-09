<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Mcp\Tool;

/**
 * Describes an argument it does not take.
 */
#[Tool('misdescribed', 'Shows one product.', arguments: ['colour' => 'What colour it is.'])]
final readonly class Misdescribed
{
    public function handle(ProductId $input): string
    {
        return (string) $input->id;
    }
}
