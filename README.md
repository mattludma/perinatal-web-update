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
| Node.js | 22.22 or newer |  |
| MariaDB | 13.1 | or MySQL 8.0|
| Symfony CLI | 5.9 or newer | used as the local web server |
| Git | any | |

## The `.env` file

Create a `.env` file in the project root (it is ignored by git):

```dotenv
#APP_ENV=prod
APP_ENV=dev
APP_SECRET=any-long-random-string
DATABASE_URL=mysql://periuser:peripass@127.0.0.1:3306/peri_schema
```

- Use `APP_ENV=prod` to run without the debug toolbar. In `prod` you must clear the cache after every code or template change: `php bin/console cache:clear`.
- `DATABASE_URL` assumes a local MySQL or MariaDB user `periuser` with password `peripass` and a database `peri_schema`. The URL starts with `mysql://` for MariaDB too. Create the user first; the database itself is created in [Install and run the project](#install-and-run-the-project).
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

1. Install [Git](https://git-scm.com/), [Node.js 22](https://nodejs.org/) and [MariaDB 13.1](https://mariadb.org/download/) (the MSI installer; it asks you to set a `root` password).
2. Create the database user. Open the MariaDB command prompt that the installer adds to the Start menu and run this; it asks for the `root` password:
   ```sh
   mariadb -uroot -p -e "CREATE USER 'periuser'@'localhost' IDENTIFIED BY 'peripass'; GRANT ALL ON peri_schema.* TO 'periuser'@'localhost';"
   ```
3. Download PHP 8.3 (the "Non Thread Safe" x64 zip) from https://windows.php.net/download, unpack it, add the folder to `PATH`, copy `php.ini-development` to `php.ini` and apply the [PHP settings](#php-settings).
4. Install the Symfony CLI, for example with [Scoop](https://scoop.sh/): `scoop install symfony-cli`.
5. Install Composer 2 globally with the installer from https://getcomposer.org/download/.
6. Check the versions: `php -v`, `composer --version`, `node -v`. `symfony local:php:list` shows which PHP the Symfony CLI will use; it must be 8.3.

## macOS

1. Install Homebrew, git, Node.js and PHP 8.3 if not installed already
2. Install Symfony CLI and Composer 2:
   ```sh
   brew install symfony-cli/tap/symfony-cli
   brew install composer
   ```
3. Put PHP 8.3 on your `PATH` (add the line to `~/.zshrc` to make it permanent):
   ```sh
   export PATH="$(brew --prefix php@8.3)/bin:$PATH"
   ```
4. Install MariaDB and create the user. Homebrew's MariaDB logs you in as your macOS user, so no `-uroot` is needed:
   ```sh
   brew install mariadb
   brew services start mariadb
   mariadb -e "CREATE USER 'periuser'@'localhost' IDENTIFIED BY 'peripass'; GRANT ALL ON peri_schema.* TO 'periuser'@'localhost';"
   ```
   MariaDB is used instead of MySQL because Homebrew's prebuilt `mysql@8.0` and `mysql@8.4` did not start (missing `libprotobuf-lite` library, December 2026). MariaDB stores `JSON` columns as `LONGTEXT`, so do not generate new migrations from a MariaDB database.
5. Apply the [PHP settings](#php-settings) in `/opt/homebrew/etc/php/8.3/php.ini`. Homebrew's PHP already ships with most of the extensions and with a certificate bundle.
6. Check the versions: `php -v`, `composer --version`, `node -v`. `symfony local:php:list` shows which PHP the Symfony CLI will use; it must be 8.3.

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

3. Install the front-end build tools. `npm ci` installs exactly what `package-lock.json` says:

   ```sh
   npm ci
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
