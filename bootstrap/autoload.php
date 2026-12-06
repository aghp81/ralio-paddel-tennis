<?php

declare(strict_types=1);

$basePath = dirname(__DIR__);
$prefix = 'App\\';
$sourceDirectory = $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;

spl_autoload_register(static function (string $class) use ($prefix, $sourceDirectory): void {
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $sourceDirectory . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});
