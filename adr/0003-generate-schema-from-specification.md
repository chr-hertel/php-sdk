# 0003 — Generate the schema classes from the specification

- Status: Accepted
- Date: 2026-12-25

## Context

The specification publishes a JSON Schema for every protocol revision. `Mcp\Schema` was written by hand after it, so
every revision meant comparing it by eye. Things were missed: the sampling request sent `preferences` where the
specification has `modelPreferences`, and `_meta`, `lastModified` or the context of a completion were missing.

One SDK serves several protocol revisions at once, and its public API must not change with each of them:

- `2026-07-28` removed 32 definitions that servers and clients of earlier revisions still need.
- A namespace for each revision would make every application choose one, and change its code to support the next.
- Generating the newest revision only would remove classes that are still in use.

## Decision

**The value objects in `Mcp\Schema` are generated from all revisions of the schema at once**, with
`hertel/json-schema-to-php`. The generated classes are the public API, there is no layer on top.

- *Merged, not versioned.* The revisions are merged from the oldest to `draft`. Nothing is removed, new properties come
  last in the constructor, and a property is required only if all revisions that have the class require it. What only
  `draft` has is `@experimental`, and `draft` does not change what released revisions have.
- *Data is generated, behavior is written by hand.* What the SDK adds to the data, e.g. named constructors and
  validation, is in the traits of `Mcp\Schema\Behavior`. JSON-RPC, the message factory, the elicitation
  schema builder, the extensions and other classes without a counterpart in the schema are written by hand.
- *Names and exceptions are configuration.* `tools/schema/config.php` holds what the schema cannot tell. A new
  definition or property usually needs no entry. The descriptions come from the specification, and the configuration
  can add to them.
- *The order of parameters does not depend on the schema.* The schema files are sorted by name. The generator keeps the
  order of constructor parameters and enum cases in `src/Schema/.json2php.json`, and adds new ones at the end.
- *Generated code is committed.* The generator is a development dependency. CI fails if the classes are not up to date.
- *Handlers do not see the envelope.* They return a result or an error, and the SDK adds the id of the request. This
  follows SEP-3498, which separates the data from its transport. The schema has no classes for that model yet. The
  generator stops when messages have no `params` anymore, so we notice when it changes.
- *Differences between revisions on the wire belong to the codecs* in `Mcp\Server` and `Mcp\Client`, not to the classes.

A weekly workflow opens or updates one pull request with the newest state of the specification. It lists what is
breaking, what needs a look at hand-written code and what is new.

## Consequences

- Changes to a generated class go into the configuration, a trait or the generator, never into the class.
- An application can set a property that the negotiated revision doesn't have. The description of the property names
  the revisions that do.
- If a revision changes the meaning or type of an existing property, the merged schema cannot hide it. The pull request
  reports it as breaking, and the configuration has to solve it, or the change waits for a major release.
- Removing what old revisions had is a decision for a major release, made by removing the schema file of a revision.
