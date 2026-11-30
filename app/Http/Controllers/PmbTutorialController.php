<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PmbTutorialController extends Controller
{
    /**
     * Tampilkan halaman indeks seluruh panduan & tutorial role.
     */
    public function index()
    {
        $tutorials = config('tutorials', []);

        return view('pmb.tutorials.index', compact('tutorials'));
    }

    /**
     * Tampilkan detail tutorial / user manual per role.
     */
    public function show(string $role)
    {
        $tutorials = config('tutorials', []);
        $cleanRole = str_replace(['manual-', '.html'], '', $role);

        if (!isset($tutorials[$cleanRole])) {
            // Coba pencarian case-insensitive jika tidak ketemu
            $matchedKey = null;
            foreach ($tutorials as $key => $val) {
                if (strtolower($key) === strtolower($cleanRole)) {
                    $matchedKey = $key;
                    break;
                }
            }

            if ($matchedKey) {
                $cleanRole = $matchedKey;
            } else {
                return redirect()->route('tutorial.index')
                    ->with('warning', 'Panduan untuk peran tersebut tidak ditemukan.');
            }
        }

        $tutorial = $tutorials[$cleanRole];

        return view('pmb.tutorials.show', [
            'tutorial' => $tutorial,
            'tutorials' => $tutorials,
            'currentRole' => $cleanRole,
        ]);
    }
}
