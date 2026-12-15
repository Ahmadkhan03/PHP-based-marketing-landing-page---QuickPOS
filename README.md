# QuickPOS: PHP Marketing Landing Page

A responsive, PHP-powered marketing landing page for **QuickPOS**, a fictional Point of Sale (POS) product. Built for the CS4002 Fundamentals of Software Project Management semester project (FAST-NUCES Chiniot-Faisalabad, Fall 2026).

This is a landing page, not a full POS application. There is no database, real email, signup or payment processing.

## Group

| | |
|---|---|
| Group ID | N/A (solo project) |
| Group type | Solo (individual project) |
| Member | Rana M Ahmad, F22-8758 |
| GitHub | [@Ahmadkhan03](https://github.com/Ahmadkhan03) |
| Instructor | Ms. Maham Saleem |
| Jira project | https://ahmadrajput125.atlassian.net/jira/software/projects/QP (key `QP`) |
| Repository | https://github.com/Ahmadkhan03/PHP-based-marketing-landing-page---QuickPOS |

## Features

- **Navigation & Header:** QuickPOS brand, working Features / Pricing / Contact links, Sign Up CTA, and a mobile menu.
- **Hero:** headline, subheading, Get Started CTA and a POS register mockup built in HTML/CSS.
- **Features:** four feature cards (Inventory, Analytics, Customers, Integration) with icons.
- **Pricing:** Basic, Pro and Enterprise plans. Each CTA scrolls to Contact and fills in the chosen plan.
- **Contact:** Name, Email and Message form posted to PHP, with server-side validation and a thank-you page.
- **Footer:** copyright, links and social-link placeholders.

## Technologies

- PHP 8.1+ (no framework, no database)
- HTML5, CSS3 (custom styles, no template), vanilla JavaScript
- Plain-PHP automated tests
- GitHub Actions for CI
- Jira Software (Scrum) for planning

## Project structure

```
index.php               Landing page (all six sections)
contact.php             Handles the contact form POST
thank-you.php           Shown after a valid submission
includes/               Shared header/nav and footer
src/ContactValidator.php  Validation logic (no $_POST, so it can be tested directly)
src/helpers.php         Escaping, session, CSRF and redirect helpers
src/content.php         Page content (features, plans, links)
src/icons.php           Inline SVG icons
assets/css/style.css    Styles and responsive breakpoints
assets/js/main.js       Mobile menu and pricing CTA behaviour
tests/                  Automated contact-form tests
.github/workflows/ci.yml  CI pipeline
```

## Run locally

Requirements: PHP 8.1 or newer. No database, mail server or Composer needed.

1. Check PHP is installed:
   ```bash
   php -v
   ```
   On Windows you can install it with `winget install PHP.PHP.8.3`.
2. From the project folder, start PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
3. Open http://localhost:8000 in your browser.

## How the contact form works

1. The form posts `name`, `email`, `message` and a CSRF token to `contact.php` with `POST`.
2. `contact.php` calls `validate_contact()` from `src/ContactValidator.php`:
   - Name: required, at most 100 characters
   - Email: required, valid format (`FILTER_VALIDATE_EMAIL`)
   - Message: required, 10 to 2000 characters
3. If the input is invalid, the errors and the typed values are stored in the session and the visitor is redirected back to `index.php#contact`, where each error appears next to its field.
4. If the input is valid, the submission is simulated (nothing is stored or emailed) and the visitor is redirected to `thank-you.php`.

## Tests

The tests live in `tests/` and are plain PHP, with no PHPUnit needed. They call `validate_contact()` directly, so you don't have to fill in the form by hand.

Run them locally:

```bash
php tests/ContactValidatorTest.php
```

They cover empty name, whitespace-only name, invalid email formats, empty email, empty message, short message, an over-long name, valid input accepted, trimming, all fields missing and array input. The script exits with code `1` if any assertion fails, which makes CI fail.

Lint every PHP file locally (Git Bash / Linux / macOS):

```bash
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;
```

## Continuous Integration

`.github/workflows/ci.yml` runs on:

- pushes to `main`, `feature/**` and `bugfix/**`
- pull requests targeting `main`

Steps (on `ubuntu-latest`): check out the code, set up PHP 8.3, run `php -l` on every `.php` file (any syntax error fails the job), then run `tests/ContactValidatorTest.php` (any failed assertion fails the job). Results are in the repository's **Actions** tab.

## Workflow

- Every change starts as a Jira issue, e.g. `QP-12`.
- Branch from `main` with the key in the name: `feature/QP-12-contact-form` or `bugfix/QP-20-mobile-overflow`.
- Put the key in every commit message: `QP-12: Add server-side email validation`.
- Open a pull request to `main` with the key in the title. As this is a solo project, each PR gets a written self-review comment on GitHub before merging (as agreed with the instructor), and it is merged only once CI passes. Merge with "Create a merge commit".
