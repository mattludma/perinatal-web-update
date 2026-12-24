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
composer install
```

# Initial setup

## What you need

| Tool | Version | Notes |
| --- | --- | --- |
| PHP | 8.3.x | with the extensions listed below |
| Composer | 2.x | |
| Node.js | 22.x or newer |  |
| MySQL | 8.0 | |
| Symfony CLI | 5.9 or newer | used as the local web server |
| Git | any | |

## The `.env` file

Create a `.env` file in the project root (it is ignored by git):

```dotenv
APP_ENV=dev
APP_SECRET=any-long-random-string
DATABASE_URL=mysql://periuser:peripass@127.0.0.1:3306/peri_schema
```

- Use `APP_ENV=prod` to run without the debug toolbar. In `prod` you must clear the cache after every code or template change: `php bin/console cache:clear`.
- `DATABASE_URL` assumes a local MySQL user `periuser` with password `peripass` and a database `peri_schema`. Create the user in MySQL first; the database itself is created in [Install and run the project](#install-and-run-the-project).
- Values in an optional `.env.local` file override the ones in `.env`.

## PHP settings

In `php.ini`, enable these extensions:

```ini
extension=curl
extension=exif
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=zip
```

and set:

```ini
memory_limit = 2G
max_execution_time = 120
```

On Windows, PHP has no certificate bundle by default, so Composer and other HTTPS calls fail. Download `cacert.pem` from https://curl.se/docs/caextract.html and point PHP at it:

```ini
openssl.cafile = "C:\path\to\cacert.pem"
```

## Windows

1. Install [Git](https://git-scm.com/), [Node.js 22](https://nodejs.org/) and [MySQL 8.0](https://dev.mysql.com/downloads/installer/).
2. Download PHP 8.3 (the "Non Thread Safe" x64 zip) from https://windows.php.net/download, unpack it, add the folder to `PATH`, copy `php.ini-development` to `php.ini` and apply the [PHP settings](#php-settings).
3. Install the Symfony CLI, for example with [Scoop](https://scoop.sh/): `scoop install symfony-cli`.
4. Install Composer 2 globally with the installer from https://getcomposer.org/download/.
5. Check the versions: `php -v`, `composer --version`, `node -v`. `symfony local:php:list` shows which PHP the Symfony CLI will use; it must be 8.3.

## macOS

These steps were written for the PHP 7.4 setup and updated for PHP 8.3; they have not been re-tested on a Mac since the upgrade.

1. Install [Homebrew](https://brew.sh/):

   ```sh
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   (echo; echo 'eval "$(/opt/homebrew/bin/brew shellenv)"') >> ~/.zprofile
   eval "$(/opt/homebrew/bin/brew shellenv)"
   ```

2. Install Git, PHP 8.3, MySQL and the Symfony CLI:

   ```sh
   brew install git mysql@8.0
   brew tap shivammathur/php
   brew install shivammathur/php/php@8.3
   brew install symfony-cli/tap/symfony-cli
   ```

3. Put PHP 8.3 on your `PATH` (add the line to `~/.zshrc` to make it permanent):

   ```sh
   export PATH="$(brew --prefix php@8.3)/bin:$PATH"
   ```

4. Apply the [PHP settings](#php-settings) in `/opt/homebrew/etc/php/8.3/php.ini`. Homebrew's PHP already ships with most of the extensions and with a certificate bundle.
5. Install Node.js 22 with [nvm](https://github.com/nvm-sh/nvm):

   ```sh
   curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash
   nvm install 22.21
   ```

6. Install Composer 2:

   ```sh
   brew install composer
   ```

7. Check the versions: `php -v`, `composer --version`, `node -v`. `symfony local:php:list` shows which PHP the Symfony CLI will use; it must be 8.3.

## Install and run the project

Run these in the project root once the tools above are installed.

1. Install the PHP dependencies:

   ```sh
   composer install
   ```

2. Create the database, its tables and the sample data. Loading the fixtures empties the database first, so only do it on a fresh one. The fixtures also create the `admin` user for `/admin` (see `src/DataFixtures/AppFixtures.php`).

   ```sh
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   php bin/console doctrine:fixtures:load
   ```

   `doctrine:fixtures:load` is only available with `APP_ENV=dev`.

3. Install the front-end build tools. `npm ci` installs exactly what `package-lock.json` says, and `.npmrc` disables dependency install scripts, so the image optimizer binaries that `gulp` needs are downloaded explicitly:

   ```sh
   npm ci
   npm rebuild gifsicle mozjpeg optipng-bin --ignore-scripts=false
   ```

4. Start the web server and open http://localhost:8123:

   ```sh
   symfony serve --no-tls --port=8123
   ```

5. Build the CSS, JavaScript, images and icons. The command keeps running and rebuilds on every change:

   ```sh
   npx gulp code
   ```

# Notes

## Mail

- Mail feature is turned off on prod environment indefinitelly
- The contact form resender still uses Swiftmailer and reads `MAILER_URL`. If the variable is not set, `sendmail://localhost` is used (see `config/packages/swiftmailer.yaml`).
- The admin "forgotten password" e-mail uses Symfony Mailer and reads `MAILER_DSN`, `MAILER_USER_ADDRESS` and `MAILER_USER_SENDER_NAME`. Fallback values are in `config/packages/mailer.yaml`.

## Updating dependencies

Versions in `composer.json` and `package.json` are pinned to exact versions. To update a package, change its version there, run one of the commands below, and review the lock file diff before committing.
