# QuickPOS: Jira backlog (draft to enter in Jira)

Copy these into the Jira Scrum project. Jira assigns the real keys (e.g. `QP-1`), and branches, commits and PRs must use those keys.
Assignees: **A** = Rana M Ahmad, **B** = partner. Change these to match who actually does the work.

## Epics

| # | Epic | Website section |
|---|------|-----------------|
| E1 | Navigation & Header | Sticky header, brand, nav links, Sign Up CTA, mobile menu |
| E2 | Hero | Headline, subheading, Get Started CTA, POS mockup |
| E3 | Features | Four feature cards with icons |
| E4 | Pricing | Basic / Pro / Enterprise plans with CTAs |
| E5 | Contact | PHP contact form, validation, thank-you page |
| E6 | Footer | Copyright, links, social placeholders |
| E7 | Testing & CI | Automated tests, PHP lint, GitHub Actions |

## User stories

**S1 · Brand and navigation** (E1 · High · 3 pts · A)
As a visitor, I want a clear header with links to each section so that I can jump to what interests me.
- AC1: The QuickPOS logo/brand shows at the top-left and links to the top of the page.
- AC2: The Features, Pricing and Contact links scroll to their sections.
- AC3: The Sign Up button scrolls to Pricing.
- AC4: The header stays visible while scrolling.

**S2 · Mobile menu** (E1 · Medium · 2 pts · B)
As a mobile visitor, I want a menu button so that the navigation fits on a small screen.
- AC1: Below 760px the links collapse behind a menu button.
- AC2: The button toggles `aria-expanded` and opens/closes the menu.
- AC3: Choosing a link or pressing Escape closes the menu.

**S3 · Hero message and CTA** (E2 · High · 3 pts · A)
As a shop owner, I want to understand what QuickPOS does within seconds so that I decide whether to read on.
- AC1: Shows a headline, a subheading and a primary "Get Started" button.
- AC2: Get Started scrolls to Pricing; a secondary button scrolls to Features.

**S4 · POS product mockup** (E2 · Medium · 5 pts · B)
As a visitor, I want to see what the POS looks like so that the product feels real.
- AC1: The hero shows a register screen with products, a cart and a total.
- AC2: The mockup scales down on tablet and mobile with no horizontal scrolling.

**S5 · Feature cards** (E3 · High · 3 pts · B)
As a shop owner, I want to see the key features so that I know whether QuickPOS fits my needs.
- AC1: Four cards: Inventory, Analytics, Customers, Integration.
- AC2: Each card has an icon, a title and a short description.
- AC3: 4 columns on desktop, 2 on tablet, 1 on mobile.

**S6 · Pricing plans** (E4 · High · 3 pts · A)
As a buyer, I want to compare plans so that I can pick the right one.
- AC1: Basic, Pro and Enterprise are shown with price and feature list.
- AC2: The Pro plan is visually highlighted as "Most popular".
- AC3: No payment processing.

**S7 · Pricing CTAs** (E4 · Medium · 2 pts · B)
As a buyer, I want each plan's button to take me somewhere useful so that I can act on my choice.
- AC1: Each plan CTA scrolls to Contact.
- AC2: The chosen plan's name is pre-filled in an empty message box.

**S8 · Contact form** (E5 · High · 3 pts · B)
As a visitor, I want to send a message so that I can ask questions before buying.
- AC1: The form has Name, Email and Message fields and a submit button.
- AC2: The form posts to `contact.php` using POST.

**S9 · Server-side validation** (E5 · Highest · 5 pts · A)
As the business, I want submissions validated on the server so that we only receive usable messages.
- AC1: An empty name, empty email or empty message is rejected.
- AC2: An invalid email format is rejected, using PHP's `filter_var`.
- AC3: Each error is shown next to its field, and the typed values are kept.
- AC4: Validation logic lives in `src/ContactValidator.php`, separate from `$_POST`.

**S10 · Thank-you page** (E5 · Medium · 2 pts · B)
As a visitor, I want confirmation after sending so that I know it worked.
- AC1: Valid input redirects to `thank-you.php`, which greets the visitor by name.
- AC2: Opening `thank-you.php` directly redirects back to the form.

**S11 · Footer** (E6 · Medium · 2 pts · A)
As a visitor, I want a footer with links so that I can navigate from the bottom of the page.
- AC1: Shows a copyright notice with the current year.
- AC2: Has Product and Company link groups that go to page sections.
- AC3: Has social-link placeholders with accessible labels.

**S12 · Automated validation tests** (E7 · High · 3 pts · B)
As a developer, I want automated tests so that validation bugs are caught before merge.
- AC1: `tests/ContactValidatorTest.php` covers empty name, invalid email, empty message and valid input.
- AC2: A failed assertion exits with code 1.

**S13 · CI pipeline** (E7 · High · 3 pts · A)
As a team, we want CI on every push and PR so that main stays stable.
- AC1: `.github/workflows/ci.yml` runs on feature/bugfix pushes and on PRs to main.
- AC2: Runs `php -l` on every `.php` file and then the tests; any failure fails the job.

## Tasks / subtasks (examples)

- Task: Set up repository, README and .gitignore (E7 · A)
- Task: Connect GitHub to Jira (GitHub for Jira app) (E7 · B)
- Subtask of S9: Add CSRF token to the form (A)
- Subtask of S4: Make the mockup responsive (B)
- Subtask of S13: Add the PHP lint step (A)

## Suggested sprint split

| Sprint | Stories |
|---|---|
| Sprint 1 (23–29 Nov) | Repo/Jira setup task, S1, S2, S3, S4, S5, initial PHP structure |
| Sprint 2 (30 Nov–6 Dec) | S6, S7, S8, S9, S10, S11, S12, S13, responsive fixes, bugs found |

Bugs: log only real defects you actually hit, with steps to reproduce, status and resolution.
