# tl;dr

Run web locally:

```sh
symfony serve --no-tls --port=8123
```

Rebuild CSS/JS:

```sh
gulp code
```

Reinstall dependencies:

```sh
php composer.phar install
```

# coders-devstack

## ERROR
1. ošetřit error s tím, že v /design/build/ chybí složka s /img/symbol/icons.svg:

   Error: File not found with singular glob: /Users/ondrejkacmar/Dev/coders-devstack/design/build/img/symbol/icons.svg (if this was purposeful, use `allowEmpty` option)
    at Glob.<anonymous> (/Users/ondrejkacmar/Dev/coders-devstack/node_modules/glob-stream/readable.js:84:17)

2. po dokončení úprav promazat a případně doplnit README


## How to run this procjet?

Make sure you are using Node 22.21, PHP 8.3.x and Composer 2.

PHP extensions needed: curl, fileinfo, gd, intl, mbstring, exif, openssl, pdo_mysql, zip.

Symfony 4.4 is end-of-life, so Composer 2 blocks `composer update` because of open security advisories; use `composer update --no-security-blocking` (plain `composer install` works).

Install symfony CLI https://symfony.com/download - this depending on your system

make sure your symfony cli using php 8.3 by running this command: `symfony local:php:list`

Run: `composer install`

Make sure your .env.local file is OK.

Database
 - create tables: `php bin/console doctrine:migrations:migrate`
 - load data: `php bin/console doctrine:fixtures:load`

Run: `npm install`

Run: `symfony serve`

Run: `gulp code`
