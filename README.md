# About

Webpage https://perinatal.cz is currently for education purposes only, app was moved to https://nsc.uzis.cz/cs/moodpass/ and screening will be under https://zahradaprodusi.cz/

# Documentation

- [Initial setup](docs/setup.md) - tools, `.env`, PHP settings, Windows and macOS steps, installing and running the project
- [Deploy](docs/deploy.md) - test domains and deployment to the hosting
- [Notes](docs/notes.md) - mail, updating dependencies

# tl;dr

Reinstall dependencies before local development:

```sh
composer install
```
Run web locally:

```sh
symfony serve --no-tls --port=8123
```

Rebuild CSS/JS:

```sh
gulp code
```

Reinstall dependencies before deploying:

```sh
composer install --no-dev --optimize-autoloader --no-scripts
```

