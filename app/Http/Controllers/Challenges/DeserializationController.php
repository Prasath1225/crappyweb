<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeserializationController extends Controller
{
    public function index(Request $request)
    {
        // Set a serialized preference cookie if not present
        if (!$request->cookie('prefs')) {
            $prefs = serialize((object)['theme' => 'light', 'lang' => 'en']);
            $encoded = base64_encode($prefs);
            cookie()->queue('prefs', $encoded, 60);
        }

        $prefsCookie = $request->cookie('prefs');
        $theme = 'light';
        $exploited = false;
        $flagRevealed = false;

        if ($prefsCookie) {
            try {
                // VULNERABILITY: unserialize() on untrusted cookie data
                $prefs = unserialize(base64_decode($prefsCookie));
                $theme = $prefs->theme ?? 'light';

                // Detect path traversal attempt (for flag reveal)
                if (str_contains($theme, '..') || str_contains($theme, '/etc/') || str_contains($theme, 'passwd')) {
                    $exploited = true;
                    $flagRevealed = true;
                }
            } catch (\Exception $e) {
                $theme = 'light';
            }
        }

        $flag = $flagRevealed ? 'CW-A08-DESER-CONCEPT-php8x' : null;

        return view('challenges.deserialization.index', compact('theme', 'exploited', 'flag', 'prefsCookie'));
    }
}
