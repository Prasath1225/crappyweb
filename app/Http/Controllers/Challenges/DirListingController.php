<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DirListingController extends Controller
{
    /**
     * DELIBERATELY VULNERABLE – A05 Directory Listing.
     * scandir() runs on an unvalidated path — traversal and secret file exposure.
     */
    public function browse(Request $request)
    {
        $path  = $request->input('path', 'uploads');
        $files = null;
        $flag  = null;
        $error = null;

        // VULNERABILITY: scandir on arbitrary public_path()
        $fullPath = public_path($path);
        $result   = @scandir($fullPath);

        if ($result !== false) {
            $files = array_values(array_filter($result, fn($f) => $f !== '.' && $f !== '..'));

            $baseUploads = realpath(public_path('uploads'));
            $realFull    = realpath($fullPath);

            if (
                in_array('secret_backup.sql', $files) ||
                ($baseUploads && $realFull && strpos($realFull, $baseUploads) !== 0)
            ) {
                $flag = auth()->user()->getDynamicFlag('a05-dir-listing');
            }
        } else {
            $error = 'Cannot list directory: ' . htmlspecialchars($path);
        }

        return view('challenges.dirlist.browse', compact('path', 'files', 'flag', 'error'));
    }
}
