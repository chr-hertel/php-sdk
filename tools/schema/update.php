<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*
 * Copies the schemas and examples of the specification to tools/schema/spec.
 *
 * Usage: php tools/schema/update.php <checkout of modelcontextprotocol/modelcontextprotocol>
 */

$checkout = rtrim($argv[1] ?? '', '/');
$target = __DIR__.'/spec';

$schemas = '' === $checkout ? [] : glob($checkout.'/schema/*/schema.json');
if (!$schemas) {
    fwrite(\STDERR, "Pass the path to a checkout of the specification.\n");
    exit(1);
}

// everything is read and checked before anything is written, so that a broken checkout changes nothing
$files = [];
foreach ($schemas as $schema) {
    $revision = basename(dirname($schema));
    if (1 !== preg_match('/^(\d{4}-\d{2}-\d{2}|draft)$/D', $revision)) {
        fwrite(\STDERR, "Skipped a directory whose name is not a protocol revision.\n");
        continue;
    }

    // not decoded and encoded again, so that the files stay the ones of the specification
    $content = file_get_contents($schema);
    json_decode($content, flags: \JSON_THROW_ON_ERROR);
    $files["{$revision}.json"] = $content;

    $examples = [];
    foreach (glob(dirname($schema).'/examples/*/*.json') as $example) {
        $examples[basename(dirname($example)).'/'.basename($example, '.json')] = json_decode(file_get_contents($example), false, flags: \JSON_THROW_ON_ERROR);
    }

    if ([] !== $examples) {
        ksort($examples);
        $files["examples/{$revision}.json"] = json_encode($examples, \JSON_THROW_ON_ERROR | \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_PRESERVE_ZERO_FRACTION)."\n";
    }
}

// revisions are never taken back, so a missing one is a broken checkout, or a layout this script does not know
foreach (glob($target.'/*.json') as $known) {
    if (!isset($files[basename($known)])) {
        fwrite(\STDERR, sprintf("The checkout has no revision %s.\n", basename($known, '.json')));
        exit(1);
    }
}

foreach (glob($target.'/examples/*.json') as $known) {
    if (!isset($files['examples/'.basename($known)])) {
        unlink($known);
    }
}

foreach ($files as $path => $content) {
    file_put_contents($target.'/'.$path, $content);
}
