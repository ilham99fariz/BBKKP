<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of news
     */
    public function index()
    {
        $news = News::orderByRaw('CASE WHEN position IS NULL THEN 1 ELSE 0 END')
            ->orderBy('position', 'asc')
            ->orderBy('published_at', 'desc')
            ->paginate(20);

        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new news
     */
    public function create()
    {
        return view('admin.news.form');
    }

    /**
     * Store a newly created news
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title.id' => 'required|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'slug.id' => 'nullable|string|max:255',
            'slug.en' => 'nullable|string|max:255',
            'excerpt.id' => 'required|string|max:500',
            'excerpt.en' => 'nullable|string|max:500',
            'content.id' => 'required|string',
            'content.en' => 'nullable|string',
            'author' => 'required|string|max:255',
            'position' => 'nullable|integer|in:1,2,3,4',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'published_at' => 'required|date',
            'is_published' => 'boolean'
        ]);

        // Build translations arrays
        $titleTranslations = [
            'id' => $request->input('title.id'),
            'en' => $request->input('title.en') ?: null,
        ];
        $slugTranslations = [
            'id' => $request->input('slug.id') ?: Str::slug($request->input('title.id')),
            'en' => $request->input('slug.en') ?: ($request->input('title.en') ? Str::slug($request->input('title.en')) : null),
        ];
        $excerptTranslations = [
            'id' => $request->input('excerpt.id'),
            'en' => $request->input('excerpt.en') ?: null,
        ];
        $contentTranslations = [
            'id' => $request->input('content.id'),
            'en' => $request->input('content.en') ?: null,
        ];

        $data = [
            // keep legacy columns populated with Indonesian values for compatibility
            'title' => $titleTranslations['id'],
            'slug' => $slugTranslations['id'],
            'excerpt' => $excerptTranslations['id'],
            'content' => $contentTranslations['id'],
            'title_translations' => $titleTranslations,
            'slug_translations' => $slugTranslations,
            'excerpt_translations' => $excerptTranslations,
            'content_translations' => $contentTranslations,
            'author' => $request->input('author'),
            'position' => $request->input('position'),
            'published_at' => $request->input('published_at'),
            'is_published' => $request->has('is_published'),
            'views' => 0,
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Show the form for editing news
     */
    public function edit(News $news)
    {
        return view('admin.news.form', compact('news'));
    }

    /**
     * Update the specified news
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title.id' => 'required|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'slug.id' => 'nullable|string|max:255',
            'slug.en' => 'nullable|string|max:255',
            'excerpt.id' => 'required|string|max:500',
            'excerpt.en' => 'nullable|string|max:500',
            'content.id' => 'required|string',
            'content.en' => 'nullable|string',
            'author' => 'required|string|max:255',
            'position' => 'nullable|integer|in:1,2,3,4',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'published_at' => 'required|date',
            'is_published' => 'boolean'
        ]);

        // Build translations arrays
        $titleTranslations = [
            'id' => $request->input('title.id'),
            'en' => $request->input('title.en') ?: null,
        ];
        $slugTranslations = [
            'id' => $request->input('slug.id') ?: Str::slug($request->input('title.id')),
            'en' => $request->input('slug.en') ?: ($request->input('title.en') ? Str::slug($request->input('title.en')) : null),
        ];
        $excerptTranslations = [
            'id' => $request->input('excerpt.id'),
            'en' => $request->input('excerpt.en') ?: null,
        ];
        $contentTranslations = [
            'id' => $request->input('content.id'),
            'en' => $request->input('content.en') ?: null,
        ];

        $data = [
            'title' => $titleTranslations['id'],
            'slug' => $slugTranslations['id'],
            'excerpt' => $excerptTranslations['id'],
            'content' => $contentTranslations['id'],
            'title_translations' => $titleTranslations,
            'slug_translations' => $slugTranslations,
            'excerpt_translations' => $excerptTranslations,
            'content_translations' => $contentTranslations,
            'author' => $request->input('author'),
            'position' => $request->input('position'),
            'published_at' => $request->input('published_at'),
            'is_published' => $request->has('is_published'),
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diupdate!');
    }

    /**
     * Toggle publish status
     */
    public function togglePublish(News $news)
    {
        $news->update([
            'is_published' => !$news->is_published
        ]);

        $status = $news->is_published ? 'dipublikasikan' : 'di-unpublish';

        return redirect()->back()
            ->with('success', "Berita berhasil {$status}!");
    }

    /**
     * Remove the specified news
     */
    public function destroy(News $news)
    {
        // Delete image if exists
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * Handle image upload from CKEditor 5 (simpleUpload adapter)
     */
    public function uploadImage(Request $request)
    {
        try {
            $request->validate([
                'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            if (!$request->hasFile('upload')) {
                $CKEditorFuncNum = $request->get('CKEditorFuncNum', 1);
                return $this->getCKEditorResponse($CKEditorFuncNum, '', 'Tidak ada file yang diupload.');
            }

            $image = $request->file('upload');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $image->getClientOriginalName());
            $path = $image->storeAs('news-content', $filename, 'public');
            $url = Storage::url($path);
            
            $CKEditorFuncNum = $request->get('CKEditorFuncNum', 1);
            
            // CKEditor 4 callback format untuk filebrowserUploadUrl
            return $this->getCKEditorResponse($CKEditorFuncNum, $url, '');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            $CKEditorFuncNum = $request->get('CKEditorFuncNum', 1);
            return $this->getCKEditorResponse($CKEditorFuncNum, '', 'File tidak valid. Pastikan file adalah gambar dengan ukuran maksimal 2MB.');
        } catch (\Exception $e) {
            $CKEditorFuncNum = $request->get('CKEditorFuncNum', 1);
            return $this->getCKEditorResponse($CKEditorFuncNum, '', 'Gagal mengupload gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menghasilkan response CKEditor 4 yang sesuai
     */
    private function getCKEditorResponse($funcNum, $url, $message)
    {
        return response()->view('ckeditor-upload-response', [
            'funcNum' => (int) $funcNum,
            'url' => $url,
            'message' => $message,
        ])->header('Content-Type', 'text/html; charset=UTF-8');
    }
}
