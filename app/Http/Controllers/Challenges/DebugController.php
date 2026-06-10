<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebugController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A05 Security Misconfiguration.
     * Exposes debug information including database credentials.
     */
    public function info()
    {
        return view('challenges.debug.info');
    }

    /**
     * DELIBERATELY VULNERABLE – A05.
     * Triggers a debug error that reveals internal configuration.
     */
    public function triggerError()
    {
        // VULNERABILITY: debug mode leaks stack trace and env vars
        $dbConfig = [
            'host' => config('database.connections.mysql.host'),
            'database' => config('database.connections.mysql.database'),
            'username' => config('database.connections.mysql.username'),
            'password' => config('database.connections.mysql.password'), // Never expose!
        ];

        return view('challenges.debug.error', [
            'dbConfig' => $dbConfig,
            'appKey' => config('app.key'),
            'flag' => 'CW-A05-DEBUG-EXPOSED-cfg91z',
        ]);
    }

    /**
     * DELIBERATELY VULNERABLE – A05.
     * Simulates directory listing exposure.
     */
    public function storageListing()
    {
        $files = [
            ['name' => 'backup_2024_01.sql', 'size' => '4.2MB', 'date' => '2024-01-15'],
            ['name' => 'config_export.json', 'size' => '12KB', 'date' => '2024-01-10'],
            ['name' => 'users_export.csv', 'size' => '890KB', 'date' => '2024-01-08'],
            ['name' => 'flag.txt', 'size' => '32B', 'date' => '2024-01-01'],
        ];

        $flagContent = 'CW-A05-DEBUG-EXPOSED-cfg91z';

        return view('challenges.debug.listing', compact('files', 'flagContent'));
    }

    /**
     * DELIBERATELY VULNERABLE – A05.
     * Simulates exposed .env file contents.
     */
    public function envExposure()
    {
        return response(
            "APP_NAME=CrappyWeb\n" .
            "APP_ENV=production\n" .
            "APP_KEY=base64:aBcDeFgHiJkLmNoPqRsTuVwXyZ0123456789abcd==\n" .
            "APP_DEBUG=true\n" .
            "DB_HOST=db\n" .
            "DB_DATABASE=crappyweb\n" .
            "DB_USERNAME=crappyweb\n" .
            "DB_PASSWORD=crappyweb_pass\n" .
            "ADMIN_EMAIL=admin@helpdesk.local\n" .
            "SECRET_API_KEY=sk_live_FAKE_KEY_FOR_TRAINING_ONLY\n" .
            "# Flag: CW-A05-DEBUG-EXPOSED-cfg91z\n",
            200,
            ['Content-Type' => 'text/plain']
        );
    }
}
