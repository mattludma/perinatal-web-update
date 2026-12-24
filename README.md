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

The project runs on Symfony 5.4 (LTS) with Sonata Admin 4 and SonataUserBundle 5.

After upgrading an existing installation from Symfony 4.4, run `php bin/console doctrine:migrations:migrate` once (drops the user group tables / profile columns that SonataUserBundle 5 no longer has) and `php bin/console assets:install public`.

Mail: the contact form resender still uses Swiftmailer (`MAILER_URL`). The admin "forgotten password" e-mail uses Symfony Mailer: set `MAILER_DSN`, `MAILER_USER_ADDRESS` and `MAILER_USER_SENDER_NAME` (fallbacks are in `config/packages/mailer.yaml`).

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
