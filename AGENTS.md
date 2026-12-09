# Agents

The framework's [AGENTS.md](https://github.com/crabphp/framework/blob/main/AGENTS.md) holds for this package: its rules for code, comments, tests and documentation all apply. What follows is particular to MCP.

## MCP

- The package is a server only, built against MCP revision `2026-07-28`. The specification at modelcontextprotocol.io is the authority; link the section a behaviour follows.
- Tools, resources and skills are listed explicitly on a server; nothing is discovered by scanning. The one place routes are read for tools is `fromRoutes()`, which a server asks for: the routes are declared, and `#[Tool]` on an action marks the ones it takes.
- A route tool is called as a request through the whole application, never by calling its action: what guards the route (authentication, a read-only token, a project key) must guard the tool, and only the application's own middleware knows it.
- Input schemas come from the framework's validator, the same as routes; do not write a second schema reader.
- Clients of `2025-11-25`, `2025-06-18` and `2025-03-26` are served statelessly beside modern ones: a request without a protocol version in `_meta` is legacy (`Protocol\Versions::legacy()`), `initialize` is answered and forgotten, and no `Mcp-Session-Id` is ever given. Do not add sessions: everything the server answers is the same whoever asks it twice.
- A listed tool or resource is an action, prepared through `Contracts\Routing\Actions`, so its input is read and validated exactly as a route's. A class may be a route and a tool at once.
- The endpoint answers with the protocol's JSON-RPC errors, built with `Contracts\Http\Factory`, never `Contracts\Http\Errors`: an `ErrorRenderer` must not rewrite what the client parses as JSON-RPC. What middleware refuses stays the application's answer.
- An error the model can act on (arguments that do not fit, `ToolError`, an `HttpError` below 500) is the tool's result with `isError`; any other failure is logged and answered `-32603` with nothing of its message.
- An `outputSchema` is sent only where the return type says the JSON exactly: a class whose public properties are its promoted constructor parameters, all the way down. When in doubt, send none, since a client checks results against it.
- Everything a server lists is fixed when the application is defined, skills' bytes included, so that a manifest's digests are of what is served. There are no list-changed notifications until something can change while the process runs.
- `Mcp::server()` reaches the application through `App::current()`, as `Psx::page()` does: a static for declaring what is fixed before workers start, and nothing else.
- A `ToolFilter` shows; it does not guard. It hides tools from `tools/list` and discovery, and a hidden tool called by name is still called, so that the route or action that refuses it says why. Never make a filter the only thing between a caller and a tool.
- A tool's result always says `isError`, false included. Before `2026-07-28` structured content was an object, so a legacy client is sent a list or a value as `{"result": ...}`.
- `ToolCalled` is the event of this package: dispatched after every `tools/call`, failures included, through PSR-14 when the application has a dispatcher. What a listener throws is logged and never changes the answer. Do not dispatch it on any other path.
- A `#[Tool]`'s `arguments:` are descriptions laid onto the validator's schema (`Schema::describe()`), never a schema of their own: they add `description` to a property that is there, and a name that is no property stops the application when it is defined.
- Discovery's read tool calls only tools marked `readOnly: true` and is the only wrapper hinted read-only; the call tool stays unhinted, since it may call anything. The hint guards nothing, as no annotation does. A refusal by the read tool calls no tool, so it dispatches no `ToolCalled`.
- Discovery's descriptions name no application's nouns: an example query is what the server gave with `discovery(example:)`, or none.
