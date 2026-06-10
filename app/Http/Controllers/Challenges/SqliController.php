<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SqliController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A03 SQL Injection challenge target.
     * User input is interpolated directly into a raw SQL query.
     */
    public function search(Request $request)
    {
        $results = [];
        $error = null;
        $query = $request->input('q', '');

        if ($query !== '') {
            try {
                // VULNERABILITY: raw string interpolation — never do this
                $sql = "SELECT id, title, status, priority FROM tickets WHERE title LIKE '%{$query}%'";
                $results = DB::select($sql);
            } catch (\Exception $e) {
                $error = $e->getMessage(); // VULNERABILITY: expose DB errors
            }
        }

        return view('challenges.sqli.search', compact('results', 'query', 'error'));
    }
}
