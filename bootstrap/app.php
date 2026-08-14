<?php

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/vendor/autoload.php';

function dump(mixed $value): void
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
}

function dd(mixed $value): never
{
    dump($value);
    die();
}
