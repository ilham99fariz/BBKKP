<?php

namespace App\Http\Controllers;

use App\Models\DynamicPage;
use Illuminate\Http\Request;

class DynamicPageController extends Controller
{
    public function show($slug)
    {
        // Decode URL jika mengandung encoding (mis. %20 untuk spasi)
        $decodedSlug = urldecode($slug);
        
        // Try to find page by localized title first (title_{locale}), then fallback to default title
        $locale = app()->getLocale();

        // Cari berdasarkan judul dengan locale saat ini
        $page = DynamicPage::where('title_' . $locale, $decodedSlug)
            ->orWhere('title', $decodedSlug)
            ->first();

        if (! $page) {
            // Fallback ke locale lain jika tidak ditemukan
            $other = $locale === 'id' ? 'en' : 'id';
            $page = DynamicPage::where('title_' . $other, $decodedSlug)->first();
        }

        // Jika masih tidak ditemukan, coba dengan slug sebagai last resort
        if (! $page) {
            $page = DynamicPage::where('slug_' . $locale, $decodedSlug)
                ->orWhere('slug', $decodedSlug)
                ->first();
        }

        $page = $page ?? DynamicPage::where('slug', $decodedSlug)->firstOrFail();

        // Override title and content for view using locale helpers so views don't need changes
        $page->title = $page->getTitleByLocale($locale);
        $page->content = $page->getContentByLocale($locale);
        $page->slug = $page->getSlugByLocale($locale);

        return view('pages.dynamic.show', compact('page'));
    }
}
