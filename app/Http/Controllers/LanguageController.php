<?php

namespace App\Http\Controllers;

use App\Models\DynamicPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request, $locale)
    {
        // Validate locale
        if (!in_array($locale, ['id', 'en'])) {
            $locale = 'id';
        }
        
        // Store locale in session
        Session::put('locale', $locale);
        
        // If berada di halaman dinamis, arahkan ke judul sesuai locale
        $referrer = $request->header('referer');
        if ($referrer) {
            $path = parse_url($referrer, PHP_URL_PATH);
            $segments = array_values(array_filter(explode('/', trim($path, '/'))));
            $currentIdentifier = $segments[0] ?? null;

            if ($currentIdentifier) {
                // Decode URL jika mengandung encoding
                $decodedIdentifier = urldecode($currentIdentifier);
                
                // Cari halaman berdasarkan slug atau judul
                $page = DynamicPage::where('slug_id', $decodedIdentifier)
                    ->orWhere('slug_en', $decodedIdentifier)
                    ->orWhere('slug', $decodedIdentifier)
                    ->orWhere('title_id', $decodedIdentifier)
                    ->orWhere('title_en', $decodedIdentifier)
                    ->orWhere('title', $decodedIdentifier)
                    ->first();

                if ($page) {
                    // Ambil judul sesuai locale yang dipilih
                    $localizedTitle = $page->getTitleByLocale($locale);
                    return redirect()->route('dynamic.page', $localizedTitle);
                }
            }
        }
        
        // Redirect back to previous page if not a dynamic page
        return redirect()->back();
    }
}

