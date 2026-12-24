<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (!class_exists(Dotenv::class)) {
    throw new LogicException('Please run "composer require symfony/dotenv" to load the ".env" files configuring the application.');
}

// Loads .env.local.php when it exists (see "composer dump-env prod"), the .env files otherwise,
// and normalizes APP_ENV / APP_DEBUG.
(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
