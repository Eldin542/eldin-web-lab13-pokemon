# Pokémon Lookup

![CI](https://github.com/Eldin542/eldin-web-lab13-pokemon/actions/workflows/ci.yml/badge.svg)

**Live:** eldin-web-lab13-pokemon-production.up.railway.app   <!-- or https://<your-app>.onrender.com -->

Type the name of a Pokémon to see its picture, types, height and weight. The page calls its own PHP endpoint (`/api/pokemon.php`), which gets the data from [PokéAPI](https://pokeapi.co/).

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green
  (*Wait for CI* is on).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)
https://github.com/Eldin542/eldin-web-lab13-pokemon/actions/runs/52960074405
