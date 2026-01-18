@extends('layouts.admin')

@section('title', isset($news) ? 'Edit Berita' : 'Tambah Berita')
@section('page-title', isset($news) ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.news.index') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Berita
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <form action="{{ isset($news) ? route('admin.news.update', $news) : route('admin.news.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if(isset($news))
                @method('PUT')
            @endif

            <!-- Bilingual Editor: Indonesian / English -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Konten Bahasa</label>
                <div class="border border-gray-200 rounded-lg">
                    <div class="flex border-b border-gray-200 bg-gray-50">
                        <button type="button" class="px-4 py-2 text-sm font-medium"
                            data-lang-tab="id">Indonesia</button>
                        <button type="button" class="px-4 py-2 text-sm font-medium" data-lang-tab="en">English</button>
                    </div>

                    <div class="p-4 lang-panel" data-lang="id">
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Judul (ID) <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title[id]" id="title_id"
                                value="{{ old('title.id', ($news->title_translations['id'] ?? $news->title ?? '')) }}"
                                class="w-full px-3 py-2 border rounded" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Slug (ID)</label>
                            <input type="text" name="slug[id]" id="slug_id"
                                value="{{ old('slug.id', ($news->slug_translations['id'] ?? $news->slug ?? '')) }}"
                                class="w-full px-3 py-2 border rounded">
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Ringkasan / Excerpt (ID) <span
                                    class="text-red-500">*</span></label>
                            <textarea name="excerpt[id]" id="excerpt_id" rows="3"
                                class="w-full px-3 py-2 border rounded"
                                required>{{ old('excerpt.id', ($news->excerpt_translations['id'] ?? $news->excerpt ?? '')) }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Konten (ID) <span
                                    class="text-red-500">*</span></label>
                            <textarea name="content[id]" id="content_id" rows="8"
                                class="w-full px-3 py-2 border rounded"
                                required>{{ old('content.id', ($news->content_translations['id'] ?? $news->content ?? '')) }}</textarea>
                        </div>
                    </div>

                    <div class="p-4 lang-panel hidden" data-lang="en">
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Title (EN)</label>
                            <input type="text" name="title[en]" id="title_en"
                                value="{{ old('title.en', ($news->title_translations['en'] ?? '')) }}"
                                class="w-full px-3 py-2 border rounded">
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Slug (EN)</label>
                            <input type="text" name="slug[en]" id="slug_en"
                                value="{{ old('slug.en', ($news->slug_translations['en'] ?? '')) }}"
                                class="w-full px-3 py-2 border rounded">
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Excerpt (EN)</label>
                            <textarea name="excerpt[en]" id="excerpt_en" rows="3"
                                class="w-full px-3 py-2 border rounded">{{ old('excerpt.en', ($news->excerpt_translations['en'] ?? '')) }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-700">Content (EN)</label>
                            <textarea name="content[en]" id="content_en" rows="8"
                                class="w-full px-3 py-2 border rounded">{{ old('content.en', ($news->content_translations['en'] ?? '')) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid 2 Kolom: Author & Position -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Author -->
                <div>
                    <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                        Penulis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="author" id="author"
                        value="{{ old('author', $news->author ?? Auth::user()->name) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('author') border-red-500 @enderror"
                        placeholder="Nama penulis" required>
                    @error('author')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Position -->
                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                        Posisi Tampilan
                    </label>
                    <select name="position" id="position"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('position') border-red-500 @enderror">
                        <option value="">Regular (Grid Biasa)</option>
                        <option value="1" {{ old('position', $news->position ?? '') == 1 ? 'selected' : '' }}>
                            Position 1 - Featured (Tampil Besar)
                        </option>
                        <option value="2" {{ old('position', $news->position ?? '') == 2 ? 'selected' : '' }}>
                            Position 2 - Priority (Sedang Kanan Atas)
                        </option>
                        <option value="3" {{ old('position', $news->position ?? '') == 3 ? 'selected' : '' }}>
                            Position 3 - Priority (Sedang Kanan Tengah)
                        </option>
                        <option value="4" {{ old('position', $news->position ?? '') == 4 ? 'selected' : '' }}>
                            Position 4 - Priority (Sedang Kanan Bawah)
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">
                        <i class="fas fa-info-circle"></i> Atur prioritas tampilan berita di halaman utama. Maksimal 5
                        berita: 1 featured + 4 priority
                    </p>
                    @error('position')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Image Upload -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Berita
                </label>

                @if(isset($news) && $news->image)
                    <div class="mb-4">
                        <img src="{{ Storage::url($news->image) }}" alt="Current image"
                            class="h-48 w-auto rounded-lg shadow-md">
                        <p class="text-xs text-gray-500 mt-2">Gambar saat ini</p>
                    </div>
                @endif

                <div class="flex items-center justify-center w-full">
                    <label for="image"
                        class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="mb-2 text-sm text-gray-500">
                                <span class="font-semibold">Klik untuk upload</span> atau drag and drop
                            </p>
                            <p class="text-xs text-gray-500">PNG, JPG, JPEG, GIF, SVG, WEBP (MAX. 2MB)</p>
                        </div>
                        <input id="image" name="image" type="file" class="hidden"
                            accept=".jpeg,.jpg,.png,.gif,.svg,.webp" onchange="previewImage(event)">
                    </label>
                </div>

                <!-- Image Preview -->
                <div id="imagePreview" class="mt-4 hidden">
                    <img id="preview" src="" alt="Preview" class="h-48 w-auto rounded-lg shadow-md">
                </div>

                @error('image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Published At -->
            <div class="mb-6">
                <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Publikasi <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" name="published_at" id="published_at"
                    value="{{ old('published_at', isset($news) && $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('published_at') border-red-500 @enderror"
                    required>
                @error('published_at')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $news->is_published ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">
                        Publikasikan berita ini
                    </span>
                </label>
                <p class="mt-1 text-xs text-gray-500">Centang untuk mempublikasikan berita, atau biarkan sebagai draft
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.news.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>{{ isset($news) ? 'Update Berita' : 'Simpan Berita' }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Preview Image Script -->
<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const previewContainer = document.getElementById('imagePreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>

<!-- Language tab + auto-slug script -->
<script>
    // tabs
    document.querySelectorAll('[data-lang-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
            const lang = btn.getAttribute('data-lang-tab');
            document.querySelectorAll('.lang-panel').forEach(p => p.classList.add('hidden'));
            document.querySelector(`.lang-panel[data-lang="${lang}"]`).classList.remove('hidden');
        });
    });

    // Auto generate slug per locale when title typed
    function slugify(text) {
        return text.toString().toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9\-]/g, '')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    const titleId = document.getElementById('title_id');
    const slugId = document.getElementById('slug_id');
    if (titleId && slugId) {
        titleId.addEventListener('input', (e) => {
            if (!slugId.value) slugId.value = slugify(e.target.value);
        });
    }

    const titleEn = document.getElementById('title_en');
    const slugEn = document.getElementById('slug_en');
    if (titleEn && slugEn) {
        titleEn.addEventListener('input', (e) => {
            if (!slugEn.value) slugEn.value = slugify(e.target.value);
        });
    }
</script>

<!-- Optional: Rich Text Editor (TinyMCE or CKEditor) -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        height: 400,
        menubar: false,
        plu<!-- CKEditor 5 -->
            <script src = "https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
<script>
    let editorInstance;

        ClassicEditor
        .create(document.querySelector('#content'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'link', 'uploadImage', 'blockQuote', 'codeBlock', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'alignment', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                    'insertTable', 'mediaEmbed', 'horizontalLine', '|',
                    'undo', 'redo', '|',
                    'sourceEditing'
                ],
                shouldNotGroupWhenFull: true
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }
                ]
            },
            fontSize: {
                options: [
                    'tiny',
                    'small',
                    'default',
                    'big',
                    'huge'
                ]
            },
            fontFamily: {
                options: [
                    'default',
                    'Arial, Helvetica, sans-serif',
                    'Courier New, Courier, monospace',
                    'Georgia, serif',
                    'Lucida Sans Unicode, Lucida Grande, sans-serif',
                    'Tahoma, Geneva, sans-serif',
                    'Times New Roman, Times, serif',
                    'Trebuchet MS, Helvetica, sans-serif',
                    'Verdana, Geneva, sans-serif'
                ]
            },
            image: {
                toolbar: [
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'toggleImageCaption',
                    'imageTextAlternative',
                    '|',
                    'linkImage'
                ]
            },
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells',
                    'tableCellProperties',
                    'tableProperties'
                ]
            },
            link: {
                decorators: {
                    openInNewTab: {
                        mode: 'manual',
                        label: 'Open in a new tab',
                        attributes: {
                            target: '_blank',
                            rel: 'noopener noreferrer'
                        }
                    }
                }
            },
            language: 'id',
            placeholder: 'Tulis konten berita di sini...',
            minHeight: '400px'
        })
            .then(editor => {
                editorInstance = editor;
                window.editor = editor;

                console.log('CKEditor initialized successfully');

                // Set min height
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '400px', editor.editing.view.document.getRoot());
                });
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
                alert('Gagal memuat editor. Silakan refresh halaman.');