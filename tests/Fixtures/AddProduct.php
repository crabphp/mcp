<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Mcp\Tool;

#[Tool('add_product', 'Adds a product.', arguments: [
    'note' => 'Left out or null: no note.',
    'maker' => 'Who makes it.',
    'maker.country' => 'Its ISO 3166 code.',
    'parts.quantity' => 'How many of the part one product takes.',
])]
final readonly class AddProduct
{
    public function handle(NewProduct $input): string
    {
        return "Added {$input->name}.";
    }
}
