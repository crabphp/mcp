<?php

declare(strict_types=1);

namespace Crab\Mcp\Tests\Fixtures;

use Crab\Mcp\Tool;

/**
 * A route tool that describes an argument its route does not take.
 */
final readonly class Misrouted
{
    /**
     * @return array<string, int>
     */
    #[Tool('stock_show', 'Shows what is in stock.', readOnly: true, arguments: ['warehouse' => 'Which one.'])]
    public function show(int $id): array
    {
        return ['id' => $id];
    }
}
