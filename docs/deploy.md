# Test domains

- Test the deployment procedure and new changes on the test domains www.perinatal-test.site and www.kogito-test.site first.
- After testing, they can easily be deactivated, for example by renaming `.htaccess` to `_.htaccess`.

# Deploy

## 1. PHP and Database setup (first deployment only)

- In the hosting's Advanced menu, set the PHP version to 8.3.
- Add a new MySQL database in the hosting and note down the user, password and schema name.
- Make a dump of the local database:

   ```sh
   mariadb-dump peri_schema > peri_schema.sql
   ```

- If you use MySQL locally instead of MariaDB, use `mysqldump` or MySQL Workbench (Server -> Data Export -> Export to Self-Contained File) instead.
- In Hostinger, open phpMyAdmin and import the dump with the Import button.
    - A dump made by MariaDB may need small edits before MySQL accepts it, for example removing the first line with the `enable the sandbox mode` comment.


## 2. Add `.htaccess` and `.env` (first deployment only)

Add these two text files to the `public_html` folder. They only need to be created once; keep them when deploying a new version.

`.htaccess`:

```apache
RewriteCond %{REQUEST_URI} !public/
RewriteRule (.*) /public/$1 [L]
```

`.env`:

```dotenv
APP_ENV=prod
APP_SECRET=any-long-random-string
DATABASE_URL=mysql://<db_user>:<db_password>@127.0.0.1:3306/<db_name>
#MAILER_URL=sendmail://localhost
```

- `APP_ENV` must be `prod`
- `APP_SECRET` should be set to your own long random string (not the local one). The public pages work without it, but any feature that needs the secret, such as signed links, fails with an "Environment variable not found" error.
- `DATABASE_URL` must contain the user, password and schema of the hosting's database, see [Set up the database](#1-php-and-database-setup-first-deployment-only).
- The mailer only ran on the old virtual server and was never set up on Hostinger, so the value of `MAILER_URL` does not matter.

## 3. Prepare the files locally

Run these in the project root:

1. If the CSS, JavaScript or icons changed since the last deployment, raise the version numbers at the top of `templates/base.html.twig`. Without this, visitors keep seeing the old files from their browser cache.

   ```twig
   {% set dumpCSS = '34' %}  {# styles.css #}
   {% set dumpJS = '34' %}   {# scripts.js #}
   {% set dumpSVG = '34' %}  {# icons.svg #}
   ```

   The number is added to the file's URL (`styles.css?v=34`), so a new number makes browsers download the file again.

2. Build the CSS, JavaScript, images and icons into `public/build`:

   ```sh
   npm ci
   npx gulp deploy
   ```

3. Install the PHP dependencies without the development packages. `--no-scripts` skips the cache clear, which would fail locally with `APP_ENV=dev` once the development packages are gone:

   ```sh
   composer install --no-dev --optimize-autoloader --no-scripts
   ```

   When you are done deploying, run `composer install` again to get the development packages back.

## 4. Copy the files

Copy these folders and files from your local machine to the `public_html` folder on the web hosting. To speed it up, upload them as one zip and unpack it in the File Manager.
- `bin`
- `config`
- `migrations`
- `public`
- `src`
- `templates`
- `translations`
- `vendor`
- `composer.json`

Then delete the `var/cache` folder in `public_html`, so the new version does not run with the old cache.

## 5. Update DB if needed

Back up the database in phpMyAdmin (Export), then connect over SSH, go to `public_html` and run:

```sh
ssh -p 65002 <user>@<ip>
cd domains/<your-domain>/public_html
php -v
# if the PHP version is not 8.3, "/opt/alt/php83/usr/bin/php" should be used instead of "php"
#php bin/console doctrine:migrations:status
php bin/console doctrine:migrations:migrate
php bin/console cache:clear
```


