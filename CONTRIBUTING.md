# Contributing to CrappyWeb

Thank you for helping make CrappyWeb a better cybersecurity practice lab!

---

## Types of Contributions

- **New challenges** — add a challenge to an existing OWASP category or propose a new one
- **Improved content** — richer explanations, better hints, more accurate VAPT methodology
- **Bug fixes** — fix a broken endpoint, a mis-seeded flag, or an incorrect hint
- **Frontend improvements** — better UX, accessibility, mobile responsiveness
- **Documentation** — clearer setup instructions, developer docs

---

## How to Add a New Challenge

Challenges are **data-driven** — most of the work is data (a seeder + optional Blade partials), not core code changes. Here's the process:

### Step 1: Create the vulnerable endpoint

Create a controller in `app/Http/Controllers/Challenges/`. The vulnerability **must**:
- Only affect the lab's own endpoints
- Not reach external systems (for SSRF: use `SsrfGuard`)
- Be clearly commented with `// DELIBERATELY VULNERABLE – <OWASP_ID> <description>`

```php
// app/Http/Controllers/Challenges/MyNewChallengeController.php

class MyNewChallengeController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 SQL Injection
     * Input is interpolated directly into a SQL query.
     */
    public function vulnerable(Request $request)
    {
        $input = $request->input('q');
        $results = DB::select("SELECT * FROM widgets WHERE name LIKE '%{$input}%'");
        return view('challenges.my-challenge.index', compact('results'));
    }
}
```

### Step 2: Register routes

Add routes to `routes/web.php` under the appropriate middleware group (`auth` for most challenges):

```php
Route::get('/challenges/my-challenge', [MyNewChallengeController::class, 'index'])
    ->name('challenges.my-challenge');
```

### Step 3: Write the seeder data

Add your challenge to the appropriate `seedA0X()` method in `database/seeders/ChallengeSeeder.php`:

```php
$ch = Challenge::updateOrCreate(['slug' => 'a03-my-new-challenge'], [
    'category_id' => $cat->id,
    'title'       => 'Widget Injection — My New SQLi',
    'difficulty'  => 'easy',         // easy | medium | hard
    'flag_dynamic' => false,
    'flag_static'  => 'CW-A03-WIDGET-SQLI-abc123',
    'sort_order'   => 99,

    // Links (all optional but strongly encouraged)
    'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/...',
    'cwe_url'              => 'https://cwe.mitre.org/data/definitions/89.html',
    'portswigger_url'      => 'https://portswigger.net/web-security/sql-injection',

    // Teaching content (Markdown supported)
    'scenario'         => 'You are a user of the widget catalog...',
    'learn_content'    => '## What is Widget Injection?...',
    'why_test_content' => '## Why Test?...',
    'vapt_methodology' => '## VAPT Methodology...',
    'evidence_guidance' => '## Evidence Collection...',
]);

// 3-tier hints
$this->addHints($ch, [
    1 => 'Try adding a single quote to the search box.',
    2 => 'The query has 2 columns. Try: UNION SELECT NULL,NULL-- -',
    3 => 'Full payload: \' UNION SELECT flag,NULL FROM challenge_flags-- -',
]);

// Explanation
$this->addExplanation($ch,
    'Root cause in one sentence.',
    'Technical deep-dive...',
    'Business impact...',
    'How to detect this...'
);

// Remediation
$this->addRemediation($ch,
    '// Vulnerable code snippet',
    '// Secure code snippet',
    '1. Use parameterized queries\n2. ...'
);
```

### Step 4: Investigation Guide

Add a `@case` entry to the investigation guide partial at `resources/views/challenges/partials/investigation-guide.blade.php` for:
- The **goal in one line** (slot 4a)
- **Tools** (slot 4c)
- **Step-by-step testing** (slot 4d)
- **Where the flag appears** (slot 4e)
- **Why your attempt might be failing** (slot 4g)

### Step 5: Challenge-specific view (if needed)

If the challenge needs a live vulnerable endpoint the learner interacts with, create a Blade view in `resources/views/challenges/my-challenge/`. Use the existing challenge views as templates.

Add a link from the challenge detail page to your endpoint by updating the `Scenario` section in the seeder.

### Step 6: Seed and test

```bash
docker compose exec app php artisan db:seed --class=ChallengeSeeder
```

Verify:
- Challenge appears in the browser at `/challenges`
- Flag check works (submit the static flag, confirm it accepts)
- All 9 teaching sections render (some can be brief for simple challenges)
- Hints accordion works
- Links to OWASP/CWE/PortSwigger are correct

---

## Challenge Content Quality Bar

Every challenge MUST have:
- [ ] A realistic scenario within the HelpDesk portal context
- [ ] `learn_content` covering: what the vulnerability is, real-world examples, learning objectives
- [ ] `why_test_content` covering: why security pros test for it, attack scenarios
- [ ] `vapt_methodology` with: recon → testing → validation → reporting steps
- [ ] `evidence_guidance` explaining what to capture for a real report
- [ ] 3 graduated hints (tier 1 = nudge, tier 2 = bigger, tier 3 = near-solution)
- [ ] A `ChallengeExplanation` with root cause, technical detail, impact, detection
- [ ] A `ChallengeRemediation` with vulnerable code, secure code, and practices
- [ ] At least one external link (OWASP Cheat Sheet, CWE, or PortSwigger)

---

## Safety Requirements for New Challenges

All new challenges MUST:
- **Not reach the real internet** — SSRF-style challenges must use `SsrfGuard`
- **Not include real credentials** — all flags, passwords, and keys must be fake
- **Be self-contained** — the exploit must work inside the Docker environment only
- **Comment vulnerabilities** — every intentional vulnerability must have a `// DELIBERATELY VULNERABLE` comment
- **Be reversible** — the "Reset Lab" function must restore the challenge to a clean state

---

## Code Style

- PHP: follow Laravel conventions, PSR-12
- Run `./vendor/bin/pint` before submitting
- Blade: use `{{ }}` (escaped) by default — only `{!! !!}` where the vulnerability requires it, with a `{{-- VULNERABILITY --}}` comment explaining why

---

## Pull Request Checklist

- [ ] New challenge follows the data-driven format above
- [ ] Seeder is idempotent (`updateOrCreate`, not plain `create`)
- [ ] Vulnerable code is commented with `// DELIBERATELY VULNERABLE`
- [ ] All 9 teaching sections are populated
- [ ] Safety requirements met (no real internet egress, no real credentials)
- [ ] `docker compose up --build` starts cleanly
- [ ] `php artisan db:seed --force` completes without errors
- [ ] Challenge is visible and functional in the browser
- [ ] Flag check accepts the correct flag

---

## Questions

Open a GitHub issue with the `question` label.
