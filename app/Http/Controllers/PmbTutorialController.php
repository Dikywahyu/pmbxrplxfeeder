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
        $tutorials = $this->availableTutorials();

        return view('pmb.tutorials.index', compact('tutorials'));
    }

    /**
     * Tampilkan detail tutorial / user manual per role.
     */
    public function show(string $role)
    {
        $tutorials = $this->availableTutorials();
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
            } elseif (! auth()->check() && isset($tutorials['calon-mahasiswa'])) {
                return redirect()->route('tutorial.show', ['role' => 'calon-mahasiswa']);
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

    private function availableTutorials(): array
    {
        $all = config('tutorials', []);

        if (auth()->check()) {
            return $all;
        }

        return isset($all['calon-mahasiswa'])
            ? ['calon-mahasiswa' => $all['calon-mahasiswa']]
            : [];
    }
}
