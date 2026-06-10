<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CsrfController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A01 Cross-Site Request Forgery.
     * The update route has CSRF protection removed intentionally.
     */
    public function form()
    {
        return view('challenges.csrf.form');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $bio  = $request->input('bio', '');

        // VULNERABILITY: no CSRF token check — any site can forge this POST
        $user->update(['bio' => $bio]);

        $flag = $user->getDynamicFlag('a01-csrf');

        return view('challenges.csrf.form', compact('flag', 'bio'));
    }
}
