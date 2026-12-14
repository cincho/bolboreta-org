# Bolboreta website

Source code for [bolboreta.org](https://bolboreta.org), the site of the Bolboreta web studio. The site has pages for the studio, its services, contact details and legal information, in English, Spanish and Galician.

## Stack

- Symfony 8.2 and PHP 8.4, with Twig templates.
- Vite, TypeScript and React for the frontend assets, and Sass for the styles.
- PHPUnit 13 for the tests.
- Translations in English, Spanish and Galician.

## Requirements

- PHP 8.4 or later, with the `ctype` and `iconv` extensions.
- Composer.
- Node.js 20.19 or later within version 20, or 22.12 or later, and npm. These are the versions Vite 8 supports.
- The Symfony CLI is optional. It is the recommended way to run the app, because it exposes the env vars of running containers.

## Setup

```bash
composer install
npm install
npm run build
```

Start the application:

```bash
symfony serve -d
```

Without the Symfony CLI, run `php -S localhost:8000 -t public`.

## Development

```bash
npm run dev
symfony serve -d
```

In the `dev` environment the templates load the CSS and JavaScript from the Vite dev server at `http://localhost:5173`, so both commands must run. Vite reloads the browser when a Twig template changes.

`npm run build` writes the production assets to `public/build`, which the templates use in every other environment.

## URLs and locales

Each locale has a path prefix: `/en`, `/es` and `/gl`. `/` redirects to the language the browser asks for, and falls back to Spanish. Every page has a localized path:

| Page | English | Spanish | Galician |
| --- | --- | --- | --- |
| Home | `/en` | `/es` | `/gl` |
| About us | `/en/about-us` | `/es/sobre-nosotros` | `/gl/sobre-nos` |
| AI | `/en/artificial-intelligence` | `/es/inteligencia-artificial` | `/gl/intelixencia-artificial` |
| Apps | `/en/apps` | `/es/aplicaciones` | `/gl/aplicacions` |
| Community | `/en/community` | `/es/comunidad` | `/gl/comunidade` |
| Websites | `/en/websites` | `/es/paginas-web` | `/gl/paxinas-web` |
| Contact | `/en/contact-us` | `/es/contactanos` | `/gl/contactanos` |
| Cookies | `/en/cookies` | `/es/cookies` | `/gl/cookies` |
| License | `/en/license` | `/es/licencia` | `/gl/licenza` |
| Privacy policy | `/en/privacy-policy` | `/es/politica-de-privacidad` | `/gl/politica-de-privacidade` |
| Terms | `/en/terms-and-conditions` | `/es/terminos-y-condiciones` | `/gl/terminos-e-condicions` |

The routes are defined in `src/Page/Controller/PageController.php`. The locale prefix comes from `config/routes/attributes.php`.

## Translations

The page text lives in `translations/messages.en.php`, `messages.es.php` and `messages.gl.php`. The files use flat dotted keys, such as `page.about_us.why.title`. Add each key to the three files. Templates render the text with the `trans` filter. Use `raw` only when the string contains HTML, such as the `<span class="galego">` in a header.

To find keys that are used in a locale but missing from another:

```bash
php bin/console debug:translation gl --only-missing --domain=messages
php bin/console debug:translation es --only-missing --domain=messages
```

## Tests and checks

```bash
php bin/phpunit
php bin/console lint:twig templates/
php bin/console lint:translations
php bin/console lint:container
npm run lint
```

`tests/Page/Controller/PageControllerTest.php` requests every page in every locale and checks for a 200 response. Add new routes to its data provider.

## Configuration

- `.env` contains the default env vars and is committed: `APP_ENV`, `APP_SECRET` and `DEFAULT_URI`.
- `.env.local` overrides the defaults locally and is not committed.
- `DEFAULT_URI` must be set for URL generation outside an HTTP request, such as CLI commands and tests.
- Keep secrets in `.env.local` or in the vault (`php bin/console secrets:set`).
- `config/reference.php` and `config/schema.json` describe every option of the installed bundles. The container regenerates both when it rebuilds in debug mode.

## Structure

```
assets/          SCSS and the TypeScript/React entry points
config/          Symfony configuration
public/          front controller, images, icons and robots.txt
src/             controllers and the kernel
templates/       Twig templates
tests/           PHPUnit tests
translations/    messages in English, Spanish and Galician
```

## CI and deploy

`.github/workflows/ci.yaml` runs PHPUnit on every push to `master` and `develop`, and on tags. A tag also deploys: the job connects to the production host over SSH, fetches and checks out the tag, then runs `bin/deploy` from that checkout. Changes to the script take effect when they are part of the tag. The script runs `composer install --no-dev --optimize-autoloader`, `npm ci` and `npm run build`. An SSH command does not load the user's shell profiles, so the script also looks for `npm` in a login shell and an interactive shell. Node.js must be installed on the server. The production assets come from `public/build`, which is not committed.

## Conventions

`AGENTS.md` describes the conventions for the code, configuration, tests and writing in this repository.

## License

The license page at `/en/license` states the terms for this work.
