<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;

class SmugglingController extends Controller
{
    /**
     * A05 – HTTP Request Smuggling (educational / source-reading challenge).
     * Flag is hidden in an HTML comment in the HTTP transcript on the page.
     */
    public function index()
    {
        return view('challenges.smuggling.index');
    }
}
