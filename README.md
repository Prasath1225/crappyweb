# CrappyWeb — OWASP Top 10 Cybersecurity Practice Lab

<p align="center">
  <img src="https://img.shields.io/badge/OWASP-Top%2010-red?style=for-the-badge&logo=owasp" alt="OWASP Top 10">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

<p align="center">
  <strong>Learn · Break · Secure</strong><br>
  A self-hosted, deliberately vulnerable web application for practicing real-world OWASP Top 10 attacks and defenses.
</p>

---

## ⚠️ CRITICAL SAFETY WARNING

> **CrappyWeb MUST NEVER be deployed on a public-facing server, shared network, or any environment accessible to untrusted parties.**
>
> **Run it ONLY on your local machine or a completely isolated network.**
>
> This application contains intentionally exploitable vulnerabilities. Exposing it publicly **will** result in your machine being compromised.

---

## What is CrappyWeb?

CrappyWeb is an open-source, self-hosted cybersecurity practice lab covering all major OWASP Top 10 vulnerability categories. Unlike toy-form labs, every challenge is wrapped inside a **realistic HelpDesk support portal** — with tickets, user profiles, an admin panel, and role-based access — so your practice feels like a real penetration testing engagement.

It lives in the same family as DVWA, Juice Shop, and WebGoat — but focuses on:
- **Depth** — each challenge has a 10-section learning guide
- **Realism** — vulnerabilities are embedded in a believable application context
- **Frictionless setup** — one Docker command gets you running in under 2 minutes
- **Dynamic flags** — every user gets unique flags (no flag sharing between students)

---

## Challenge Overview

CrappyWeb ships **25 challenges** across 9 OWASP Top 10 categories:

| OWASP ID | Category | Challenge | Difficulty |
|----------|----------|-----------|------------|
| A01 | Broken Access Control | IDOR — Read Another User's Profile | Easy |
| A01 | Broken Access Control | Privilege Escalation via Mass Assignment | Easy |
| A01 | Broken Access Control | Cross-Site Request Forgery (CSRF) | Easy |
| A01 | Broken Access Control | Path Traversal (Directory Traversal) | Easy |
| A01 | Broken Access Control | Password Change via Parameter Tampering | Medium |
| A02 | Cryptographic Failures | Weak Password Hashing (MD5 Crack) | Easy |
| A02 | Cryptographic Failures | JWT Algorithm:None Attack | Medium |
| A03 | Injection | SQL Injection — UNION-Based Extraction | Easy |
| A03 | Injection | Reflected Cross-Site Scripting (XSS) | Easy |
| A03 | Injection | Stored Cross-Site Scripting (XSS) | Easy |
| A03 | Injection | Command Injection via Network Diagnostic Tool | Medium |
| A03 | Injection | Server-Side Template Injection (SSTI) | Medium |
| A03 | Injection | Local File Inclusion (LFI) | Medium |
| A03 | Injection | Remote File Inclusion (RFI) | Medium |
| A03 | Injection | Remote Code Execution (RCE) via eval() | Medium |
| A04 | Insecure Design | Business Logic Bypass (Priority Escalation) | Easy |
| A05 | Security Misconfiguration | Debug Mode & .env Exposure | Easy |
| A05 | Security Misconfiguration | Directory Listing | Easy |
| A05 | Security Misconfiguration | CRLF Injection / Response Tampering | Medium |
| A05 | Security Misconfiguration | HTTP Request Smuggling (Theory + Detection) | Medium |
| A06 | Vulnerable Components | Outdated Library Identification + CVE Research | Easy |
| A07 | Auth Failures | Predictable Password Reset Token | Easy |
| A08 | Data Integrity Failures | PHP Deserialization Object Injection | Medium |
| A10 | SSRF | Internal Service Discovery via SSRF | Easy |
| A10 | SSRF | Cloud Metadata Exfiltration via SSRF | Medium |

---

## What Each Challenge Teaches

Every challenge includes **10 structured learning sections**:

1. **Vulnerability Overview** — what it is, business impact, real-world examples
2. **Why We Test For It** — attack scenarios, VAPT context
3. **Scenario** — realistic HelpDesk portal context that embeds the vulnerability
4. **Investigation Guide** — goal, how it works, tools, step-by-step testing, 3-tier graduated hints, common failure modes
5. **Flag Submission** — dynamic per-user flag to verify you succeeded (no cheating via flag sharing)
6. **Explanation** — root cause, vulnerable code, technical deep-dive (unlocked after solving)
7. **VAPT Methodology** — recon → test → validate → report workflow
8. **Evidence Collection** — what to capture for a real pentest report
9. **Remediation** — vulnerable code vs secure code side-by-side
10. **Reference Links** — OWASP Cheat Sheet, CWE, PortSwigger Academy

---

## Screenshots

### Challenge Index — Browse all vulnerabilities grouped by OWASP category
```
┌─────────────────────────────────────────────────────────────────┐
│  A01 — Broken Access Control                                    │
│  ── Easy ──────────────────────────────────────────            │
│  [IDOR Profile]  [Privilege Escalation]  [CSRF]  [Path Traversal]│
│  ── Medium ────────────────────────────────────────            │
│  [Password Tampering]                                           │
│                                                                 │
│  A03 — Injection                                                │
│  ── Easy ──────────────────────────────────────────            │
│  [SQL Injection]  [Reflected XSS]  [Stored XSS]                │
│  ── Medium ────────────────────────────────────────            │
│  [Cmd Injection]  [SSTI]  [LFI]  [RFI]  [RCE]                 │
└─────────────────────────────────────────────────────────────────┘
```

### Challenge Detail Page — 10-section learning guide per challenge
```
┌─────────────────────────────────────────────────────────────────┐
│  A03 — Command Injection                         [Medium]       │
│  ─────────────────────────────────────────────────────         │
│  📖 Vulnerability Overview    🎯 Scenario                       │
│  🔬 Investigation Guide       🚩 Submit Flag                    │
│  💡 Explanation (unlocks)     🔧 Remediation                    │
│  📋 Evidence Collection       🔗 References                     │
└─────────────────────────────────────────────────────────────────┘
```

### Investigation Guide — Step-by-step attack guidance
```
┌─────────────────────────────────────────────────────────────────┐
│  Goal: Chain OS commands via the ping tool                      │
│  Tools: Burp Suite · curl · Browser                             │
│  Steps:                                                         │
│    1. Navigate to /challenges/cmd/ping                          │
│    2. Enter 127.0.0.1; id in the host field                     │
│    3. Observe uid=33(www-data) in output → flag revealed        │
│  Hints: [Tier 1 — Nudge] [Tier 2 — Bigger Hint] [Tier 3 — Solution] │
└─────────────────────────────────────────────────────────────────┘
```

---

## Quick Start

**Prerequisites:** [Docker Desktop](https://www.docker.com/products/docker-desktop/) with Docker Compose (v2)

### Option A — One-command start (recommended)

```bash
git clone https://github.com/Prasath1225/crappyweb.git
cd crappyweb
cp .env.example .env
chmod +x start.sh && ./start.sh
```

The `start.sh` script automatically cleans up old containers, builds the image, starts all services, and waits until the app is ready.

### Option B — Manual steps

```bash
git clone https://github.com/Prasath1225/crappyweb.git
cd crappyweb
cp .env.example .env
docker compose down --remove-orphans   # clean up any old containers first
docker compose up --build
```

Open **http://localhost:8080** in your browser (allow ~60 seconds on first run for DB migrations and seeding).

The entrypoint script automatically:
- Generates the Laravel app key
- Runs all database migrations
- Seeds the database (users, categories, all 23 challenges, tickets)

### Stopping the lab

```bash
docker compose down
```

### First-time build taking too long?

Check live logs in a second terminal:
```bash
docker compose logs -f app
```

---

## Default Accounts

| Email | Password | Role | Used For |
|-------|----------|------|----------|
| `admin@helpdesk.local` | `Admin@HelpDesk1` | Admin | Admin panel access, ticket management |
| `alice@helpdesk.local` | `password123` | User | A07 Weak Reset target account |
| `bob@helpdesk.local` | `qwerty` | User | A02 MD5 crack target |

> **Tip:** Register your own account to get personal dynamic flags and track your own progress independently.

---

## How the Flag System Works

CrappyWeb uses **dynamic per-user flags** — every user gets a unique flag for each challenge:

```
CW-A1B2C3D-42   ← unique to your user ID
```

Flags are computed as:
```
sha256(challenge_slug + user_id + APP_KEY) → first 7 hex chars + user_id
```

This means:
- You cannot copy another student's flag
- Each solve is independently verified
- Flags reset when you reset your lab progress

Some theory-based challenges (like HTTP Request Smuggling) use static flags since they cannot be actively exploited in a local lab.

---

## Resetting the Lab

If a challenge has corrupted data (SQL injection, access control abuse, etc.):

**Via UI:**  
Admin Panel → Reset Lab → type `RESET` to confirm

**Via CLI:**
```bash
docker compose exec app php artisan db:seed --force
```

This re-seeds all data and clears all challenge progress scores.

---

## Architecture

```
crappyweb/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/                  # Admin panel
│   │   ├── Auth/                   # Login, register
│   │   └── Challenges/             # 15+ per-challenge vulnerable controllers
│   │       ├── SqliController.php  # A03 SQL injection
│   │       ├── XssController.php   # A03 XSS (stored + reflected)
│   │       ├── InjectionController.php  # A03 Command injection
│   │       ├── SstiController.php  # A03 SSTI
│   │       ├── LfiController.php   # A03 LFI
│   │       ├── RfiController.php   # A03 RFI
│   │       ├── RceController.php   # A03 RCE
│   │       ├── CsrfController.php  # A01 CSRF
│   │       ├── PathTraversalController.php  # A01 Path Traversal
│   │       ├── AuthChallengeController.php  # A02/A07 Auth
│   │       ├── SsrfController.php  # A10 SSRF
│   │       ├── DirListingController.php # A05 Directory Listing
│   │       ├── CrlfController.php  # A05 CRLF Injection
│   │       ├── SmugglingController.php  # A05 HTTP Smuggling
│   │       └── JwtController.php   # A02 JWT
│   ├── Models/                     # Eloquent models (Challenge, User, Ticket…)
│   └── Services/SsrfGuard.php      # SSRF egress allowlist
├── database/
│   ├── migrations/                 # Full schema
│   └── seeders/ChallengeSeeder.php # All challenge content + hints
├── resources/views/
│   ├── challenges/
│   │   ├── index.blade.php         # Challenge browser
│   │   ├── show.blade.php          # 10-section detail page
│   │   └── partials/
│   │       └── investigation-guide.blade.php
│   └── layouts/app.blade.php
├── docker/
│   ├── php/
│   │   ├── Dockerfile              # PHP 8.2-FPM + extensions
│   │   ├── entrypoint.sh           # Auto-migrate + seed on startup
│   │   └── local.ini               # PHP config (allow_url_include for RFI lab)
│   ├── nginx/default.conf          # Nginx config
│   └── ssrf-mocks/                 # Fake internal-api + metadata services
└── docker-compose.yml
```

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12, PHP 8.2-FPM |
| Frontend | Blade templates, Bootstrap 5, Bootstrap Icons, Chart.js |
| Database | MySQL 8.0 |
| Auth | Laravel built-in + Spatie Laravel Permission |
| Infrastructure | Docker + Docker Compose (named volumes) |
| Web server | Nginx 1.25 |

---

## SSRF Safety

The A10 (SSRF) challenges are **egress-locked**:

- `SsrfGuard` only permits fetches to `internal-api` and `metadata.internal`
- Both are fake Nginx containers inside the Docker network with static JSON
- No real internet egress is possible from the SSRF endpoint
- The fake "AWS IAM credentials" are clearly labeled and non-functional

---

## Troubleshooting

**App won't start / 500 error on first run:**
```bash
docker compose down -v
docker compose up --build
```

**"Class not found" or Blade errors after code changes:**
```bash
docker compose exec app php artisan optimize:clear
```

**Reseed challenges after updating:**
```bash
docker compose exec app php artisan db:seed --class=ChallengeSeeder --force
```

**View Laravel logs:**
```bash
docker compose logs app
# or
docker compose exec app tail -f storage/logs/laravel.log
```

**Rebuild PHP image (after changing docker/php/ files):**
```bash
docker compose up --build
```

---

## Who Is This For?

- **Students** learning web application security / ethical hacking
- **Security trainers** who need a local lab for workshops
- **Developers** learning to write secure code by seeing the vulnerable version first
- **CTF players** practicing OWASP-category challenges
- **Pentesters** warming up on known-vulnerable targets before real engagements

---

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) to add new challenges via pull request.

Ideas for new challenges: file upload vulnerabilities, XXE, OAuth misconfigurations, GraphQL injection, race conditions.

---

## License

MIT — see [LICENSE](LICENSE)

---

<p align="center">
  Built for the cybersecurity community by <a href="https://github.com/Prasath1225">Prasath1225</a>. Use responsibly. Happy hacking. 🔐
</p>
