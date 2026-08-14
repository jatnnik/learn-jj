<?php

declare(strict_types=1);

use App\Classes\User;

require_once __DIR__ . '/../bootstrap/app.php';

$user = new User(firstName: 'John', lastName: 'Doe', email: 'john.doe@example.com');

dump($user);
