<?php

declare(strict_types=1);

namespace Crab\Mcp;

/**
 * Marks a class with handle() as a tool an MCP server can list. The class
 * is an action like any route's: handle() takes the arguments as one input
 * class or a #[Fields] Data, validated against its types and rules before
 * it runs, and the user and the request by their types.
 *
 *     #[Tool('show_product', 'Shows one product by its id.', readOnly: true)]
 *     final readonly class ShowProduct
 *     {
 *         public function handle(ProductId $input): Product { ... }
 *     }
 *
 * On a method of a route's action, it makes that route a tool of a
 * server that takes its tools fromRoutes():
 *
 *     #[Tool('errors_list', 'Lists a project\'s issues.', readOnly: true)]
 *     public function index(int $id, #[FromQuery] IssueFilter $filter): array
 *
 * The hints are what a client may show or weigh; they promise nothing.
 *
 * What an argument's name and type do not say, $arguments says, each as
 * the "description" of its property in the tool's inputSchema:
 *
 *     #[Tool('site_create', 'Creates a site.', arguments: [
 *         'daemon' => 'Left out: the preset\'s daemon. null: none.',
 *         'owner.email' => 'Where the site\'s notices are sent.',
 *     ])]
 *
 * A dot reaches a field of an object, or of each object of a list. A name
 * the tool does not take stops the application when it is defined.
 *
 * @see https://modelcontextprotocol.io/specification/2026-07-28/server/tools#tool
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
final readonly class Tool
{
    /**
     * @param string $name How the client calls it: 1 to 128 letters, digits, "_", "-" and ".", unique on its server.
     * @param string $description What it does and when to use it, for the model.
     * @param string|null $title A name for people.
     * @param bool|null $readOnly It changes nothing.
     * @param bool|null $destructive What it changes it may delete or overwrite.
     * @param bool|null $idempotent Calling it again with the same arguments changes nothing more.
     * @param bool|null $openWorld It reaches outside the application, as a web search does.
     * @param array<string, string> $arguments What each argument is for, by its name, for the model.
     */
    public function __construct(
        public string $name,
        public string $description,
        public ?string $title = null,
        public ?bool $readOnly = null,
        public ?bool $destructive = null,
        public ?bool $idempotent = null,
        public ?bool $openWorld = null,
        public array $arguments = [],
    ) {}
}
