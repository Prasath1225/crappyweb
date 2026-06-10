<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChallengeCategory;

class ChallengeCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'owasp_id' => 'A01',
                'name' => 'Broken Access Control',
                'slug' => 'broken-access-control',
                'description' => 'Access control enforces policy such that users cannot act outside of their intended permissions. Failures typically lead to unauthorized information disclosure, modification, or destruction of data, or performing a business function outside the user\'s limits.',
                'icon' => 'bi-lock-fill',
                'color' => 'danger',
                'sort_order' => 1,
            ],
            [
                'owasp_id' => 'A02',
                'name' => 'Cryptographic Failures',
                'slug' => 'cryptographic-failures',
                'description' => 'Failures related to cryptography (or lack thereof). These often lead to exposure of sensitive data. Focus on data in transit and at rest, and whether strong algorithms and proper key management are in use.',
                'icon' => 'bi-key-fill',
                'color' => 'warning',
                'sort_order' => 2,
            ],
            [
                'owasp_id' => 'A03',
                'name' => 'Injection',
                'slug' => 'injection',
                'description' => 'Injection flaws occur when untrusted data is sent to an interpreter as part of a command or query. SQL, NoSQL, OS, and LDAP injection can result in data loss, corruption, or denial of service.',
                'icon' => 'bi-terminal-fill',
                'color' => 'danger',
                'sort_order' => 3,
            ],
            [
                'owasp_id' => 'A04',
                'name' => 'Insecure Design',
                'slug' => 'insecure-design',
                'description' => 'Insecure design is a broad category representing different weaknesses expressed as "missing or ineffective control design." It differs from insecure implementation — an insecure design cannot be fixed by a perfect implementation.',
                'icon' => 'bi-diagram-3-fill',
                'color' => 'warning',
                'sort_order' => 4,
            ],
            [
                'owasp_id' => 'A05',
                'name' => 'Security Misconfiguration',
                'slug' => 'security-misconfiguration',
                'description' => 'Security misconfiguration is the most commonly seen issue. Application stacks can be misconfigured at any level — network, platform, web server, application server, database, frameworks, custom code, and pre-installed virtual machines.',
                'icon' => 'bi-gear-fill',
                'color' => 'info',
                'sort_order' => 5,
            ],
            [
                'owasp_id' => 'A06',
                'name' => 'Vulnerable & Outdated Components',
                'slug' => 'vulnerable-outdated-components',
                'description' => 'Components such as libraries, frameworks, and other software modules run with the same privileges as the application. If a vulnerable component is exploited, such an attack can facilitate data loss or server takeover.',
                'icon' => 'bi-boxes',
                'color' => 'secondary',
                'sort_order' => 6,
            ],
            [
                'owasp_id' => 'A07',
                'name' => 'Identification & Authentication Failures',
                'slug' => 'auth-failures',
                'description' => 'Confirmation of the user\'s identity, authentication, and session management is critical to protect against authentication-related attacks. Weaknesses can allow attackers to compromise passwords, keys, or session tokens.',
                'icon' => 'bi-person-lock',
                'color' => 'warning',
                'sort_order' => 7,
            ],
            [
                'owasp_id' => 'A08',
                'name' => 'Software & Data Integrity Failures',
                'slug' => 'integrity-failures',
                'description' => 'Failures relating to code and infrastructure that do not protect against integrity violations — insecure deserialization, auto-update without verification, and CI/CD pipeline integrity failures.',
                'icon' => 'bi-shield-slash-fill',
                'color' => 'dark',
                'sort_order' => 8,
            ],
            [
                'owasp_id' => 'A10',
                'name' => 'Server-Side Request Forgery (SSRF)',
                'slug' => 'ssrf',
                'description' => 'SSRF flaws occur whenever a web application is fetching a remote resource without validating the user-supplied URL. This allows an attacker to coerce the application to send a crafted request to an unexpected destination.',
                'icon' => 'bi-arrow-left-right',
                'color' => 'primary',
                'sort_order' => 9,
            ],
        ];

        foreach ($categories as $cat) {
            ChallengeCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
