<?php

$routesJson = file_get_contents(__DIR__ . '/routes.json');
$routes = json_decode($routesJson, true);
$definedNames = [];
foreach ($routes as $r) {
    if (!empty($r['name'])) {
        $definedNames[$r['name']] = $r['action'];
    }
}

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__ . '/resources/views')
);
$missing = [];
$used = [];

foreach ($files as $file) {
    if ($file->getExtension() !== 'php') continue;
    $path = $file->getPathname();
    if (str_contains($path, '/Old/')) continue;

    $content = file_get_contents($path);
    if (preg_match_all('/route\(\s*[\'"]([^\'"]+)[\'"]/', $content, $matches)) {
        foreach ($matches[1] as $name) {
            $used[$name][] = str_replace(__DIR__ . '/', '', $path);
            if (!isset($definedNames[$name])) {
                $missing[$name][] = str_replace(__DIR__ . '/', '', $path);
            }
        }
    }
}

// Check app/ directory too
$appFiles = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__ . '/app')
);
foreach ($appFiles as $file) {
    if ($file->getExtension() !== 'php') continue;
    $path = $file->getPathname();
    if (str_contains($path, '/Old/')) continue;

    $content = file_get_contents($path);
    if (preg_match_all('/route\(\s*[\'"]([^\'"]+)[\'"]/', $content, $matches)) {
        foreach ($matches[1] as $name) {
            $used[$name][] = str_replace(__DIR__ . '/', '', $path);
            if (!isset($definedNames[$name])) {
                $missing[$name][] = str_replace(__DIR__ . '/', '', $path);
            }
        }
    }
}

echo "=== MISSING ROUTES ===\n";
print_r($missing);

echo "\n=== DEFINED ROUTES CHECK ===\n";
echo "Total defined named routes: " . count($definedNames) . "\n";
echo "Total unique called routes: " . count($used) . "\n";
