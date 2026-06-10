<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PathTraversalController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A01 Path Traversal.
     * No sanitisation of the file parameter — allows traversal outside the base dir.
     */
    public function download(Request $request)
    {
        $file    = $request->input('file', 'readme.txt');
        $baseDir = storage_path('app/challenge-files');
        $path    = $baseDir . DIRECTORY_SEPARATOR . $file;

        $flag    = null;
        $content = null;
        $error   = null;

        // VULNERABILITY: realpath() reveals traversal — but we still serve the file
        $resolved = realpath($path);
        $realBase = realpath($baseDir);

        if ($resolved && $realBase && strpos($resolved, $realBase) !== 0) {
            // Traversal detected — show flag
            $flag = auth()->user()->getDynamicFlag('a01-path-traversal');
            if (is_readable($resolved)) {
                $content = file_get_contents($resolved);
            }
        } elseif ($resolved && is_readable($resolved)) {
            $content = file_get_contents($resolved);
        } else {
            $error = 'File not found: ' . htmlspecialchars($file);
        }

        return view('challenges.path-traversal.download', compact('file', 'content', 'flag', 'error'));
    }
}
