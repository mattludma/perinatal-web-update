# Notes

## Mail

- Mail feature is turned off on prod environment indefinitelly
- The contact form resender still uses Swiftmailer and reads `MAILER_URL`. If the variable is not set, `sendmail://localhost` is used (see `config/packages/swiftmailer.yaml`).
- The admin "forgotten password" e-mail uses Symfony Mailer and reads `MAILER_DSN`, `MAILER_USER_ADDRESS` and `MAILER_USER_SENDER_NAME`. Fallback values are in `config/packages/mailer.yaml`.

## Updating dependencies

Versions in `composer.json` and `package.json` are pinned to exact versions. To update a package, change its version there, run one of the commands below, and review the lock file diff before committing.
