<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Mcp\Tool;

/**
 * Lists descriptions without the arguments they are of.
 */
#[Tool('undescribed', 'Shows one product.', arguments: ['The product to show.'])]
final readonly class Undescribed
{
    public function handle(ProductId $input): string
    {
        return (string) $input->id;
    }
}
