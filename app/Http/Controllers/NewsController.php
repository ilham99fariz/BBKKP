<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of news.
     */
    public function index()
    {
        $locale = app()->getLocale();

        $query = News::published();

        // On English locale, show only items that have English content
        if ($locale === 'en') {
            $query->whereNotNull('content_en')->where('content_en', '!=', '');
        }

        $news = $query->latest()->paginate(6);

        // Map localized fields for display
        $news->getCollection()->transform(function ($item) use ($locale) {
            $item->title = $item->getTitleByLocale($locale);
            $item->excerpt = $item->getExcerptByLocale($locale);
            return $item;
        });

        return view('pages.news.index', compact('news'));
    }

    /**
     * Display the specified news.
     */
    public function show(string $slug)
    {
        $locale = app()->getLocale();

        // Find by localized slug first, then fallback
        $news = News::where('slug_' . $locale, $slug)
            ->orWhere('slug', $slug)
            ->first();

        if (! $news) {
            $other = $locale === 'id' ? 'en' : 'id';
            $news = News::where('slug_' . $other, $slug)->orWhere('slug', $slug)->first();
        }

        if (! $news || !$news->is_published || $news->published_at > now()) {
            abort(404);
        }

        // Localize fields for view
        $news->title = $news->getTitleByLocale($locale);
        $news->excerpt = $news->getExcerptByLocale($locale);
        $news->content = $news->getContentByLocale($locale);

        // Increment views
        $news->incrementViews();

        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($item) use ($locale) {
                $item->title = $item->getTitleByLocale($locale);
                $item->excerpt = $item->getExcerptByLocale($locale);
                return $item;
            });

        return view('pages.news.show', compact('news', 'relatedNews'));
    }
}
