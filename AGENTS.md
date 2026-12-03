# AGENTS.md

Guidance for AI coding agents working in this repository. It is read at the start of every
session, so it only contains what is specific to this project and not obvious from the code.

## Project

MicroSymfony is a Symfony 8.2 application template (PHP 8.4+). Other projects start from it, so
changes must stay small, idiomatic and showcase current Symfony best practices.

- Stack: Symfony, Twig 3, Doctrine ORM 3 with SQLite, AssetMapper + importmap (no Node build),
  Stimulus, Turbo, Pico CSS, Biome for JS/CSS.
- Exact versions: `composer.json`, `composer.lock` and `importmap.php` are the source of truth.
- Databases: `var/data.db` (dev) and `var/data_test.db` (test), see `.env` and `.env.test`.

## Commands

Two equivalent task runners: Castor (`castor.php`, preferred) and Make (`Makefile`). When you add
or change a task, update both.

| Goal                         | Castor                                     | Make                           |
|------------------------------|--------------------------------------------|--------------------------------|
| All tests                    | `castor test`                              | `make test`                    |
| Filter tests                 | `filter=testSlugify castor test`           | `make test filter=testSlugify` |
| One suite                    | `castor test:unit` (`api`, `e2e`, …)       | `make test-unit`               |
| Static analysis              | `castor stan`                              | `make stan`                    |
| Fix code style (PHP, JS/CSS) | `castor fix`                               | `make fix`                     |
| All linters                  | `castor lint`                              | `make lint`                    |
| Full local CI                | `castor ci`                                | `make ci`                      |

- PHPStan reads the dev container (`var/cache/dev/App_KernelDevDebugContainer.xml`): run
  `make warmup` (or `bin/console cache:warmup --env=dev`) first when it is missing or after a
  config/service change.
- `lint` validates the Doctrine schema of the dev database: run `castor load-fixtures` if
  `var/data.db` does not exist. `castor ci` does it for you (it recreates `var/data.db`).
- Run php-cs-fixer through the tasks: they set the environment it needs.

## Definition of done

A change is finished only when the tests pass, PHPStan passes (level max, bleeding edge) and the
code style is fixed. Also run `lint:container` after a config change and `lint:twig` after a
template change; when in doubt, run `castor ci`. Report the checks you ran, and say so when one
was skipped or failed.

## Conventions

- **Actions (ADR)**: one `final` class per page in `src/Controller`, named `*Action`, with a single
  `__invoke()`. The route name is `self::class` and the template is
  `templates/App/Controller/<Action>.html.twig`, rendered with `self::class.'.html.twig'`.
  Template-only pages are declared in `config/routes.php` with `TemplateController`.
- **PHP**: `declare(strict_types=1)`, `final` classes, `readonly` services, `#[\Override]` on
  overridden methods. php-cs-fixer (`@Symfony`, `@Symfony:risky`) owns formatting and import
  order: don't fight it.
- **Configuration is PHP only** (`App::config([...])`), never YAML. When a Flex recipe adds a YAML
  file, convert it to PHP and update that recipe's `files` entry in `symfony.lock`, otherwise Flex
  adds the YAML file back.
- **Config files can be loaded several times in one process**: don't declare `const`, functions or
  classes in them, use local variables.
- **Tests**: suites live in `tests/{Unit,Integration,Functional,Api,E2E}` (see
  `phpunit.xml.dist`) and mirror `src/`. Use `#[CoversClass]` attributes (not `@covers`) and link
  code and tests with `@see`. Every new page needs a test; `StaticRoutesSmokeTest` already checks
  that static routes don't return a 500.
- **Fixtures**: Foundry factories in `src/Factory`, stories in `src/Story`.
- **Version notes in comments** ("since Symfony 8.1") record when a feature appeared: keep them
  as they are when upgrading.

## Files you must not edit

- Generated: `config/reference.php`, `config/schema.json` (dumped in debug mode), `var/`.
- `.gitignore` blocks between `###> vendor/package ###` markers belong to Flex recipes and get
  rewritten: put custom entries in the `misc` block.

## Symfony upgrades

When bumping the Symfony minor version, update in the same change: the `symfony/*` constraints
and `extra.symfony.require` in `composer.json`, `README.md` (badge, About, Stack), the Project
section above, `agents/downgrade-to-symfony-7-4-LTS.md` and the `@see` links in
`.github/ISSUE_TEMPLATE/`. Then look for new deprecations in `var/log/dev.log` and run the full CI.

## Task guides

`agents/` holds step-by-step guides for larger tasks: downgrade to Symfony 7.4 LTS, remove
Doctrine, normalize `composer.json`. Follow the matching guide when asked to do one of them.

## Maintaining this file

Keep it short and factual. Update it in the same change as the command, path or convention it
describes. Don't add generic advice an agent already knows.
