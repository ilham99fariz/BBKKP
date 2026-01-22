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

                <!-- Title -->
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Judul Berita <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $news->title ?? '') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                        placeholder="Masukkan judul berita" required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Title EN -->
                <div class="mb-6">
                    <label for="title_en" class="block text-sm font-medium text-gray-700 mb-2">
                        Judul Berita (English)
                    </label>
                    <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $news->title_en ?? '') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title_en') border-red-500 @enderror"
                        placeholder="Enter news title in English">
                    @error('title_en')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Excerpt -->
                <div class="mb-6">
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                        Ringkasan/Excerpt <span class="text-red-500">*</span>
                    </label>
                    <textarea name="excerpt" id="excerpt" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('excerpt') border-red-500 @enderror"
                        placeholder="Ringkasan singkat berita (maks 200 karakter)"
                        required>{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Ringkasan ini akan muncul di halaman utama berita</p>
                    @error('excerpt')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Excerpt EN -->
                <div class="mb-6">
                    <label for="excerpt_en" class="block text-sm font-medium text-gray-700 mb-2">
                        Ringkasan/Excerpt (English)
                    </label>
                    <textarea name="excerpt_en" id="excerpt_en" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('excerpt_en') border-red-500 @enderror"
                        placeholder="Short summary in English (max 200 chars)">{{ old('excerpt_en', $news->excerpt_en ?? '') }}</textarea>
                    @error('excerpt_en')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div class="mb-6">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Konten Berita <span class="text-red-500">*</span>
                    </label>
                    <textarea name="content" id="content" rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content') border-red-500 @enderror">{{ old('content', $news->content ?? '') }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content EN -->
                <div class="mb-6">
                    <label for="content_en" class="block text-sm font-medium text-gray-700 mb-2">
                        Konten Berita (English)
                    </label>
                    <textarea name="content_en" id="content_en" rows="15"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content_en') border-red-500 @enderror">{{ old('content_en', $news->content_en ?? '') }}</textarea>
                    @error('content_en')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Grid 2 Kolom: Author & Position -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Author -->
                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                            Penulis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="author" id="author"
                            value="{{ old('author', $news->author ?? (Auth::check() ? Auth::user()->name : '')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('author') border-red-500 @enderror"
                            placeholder="Nama penulis" required>
                        @error('author')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Position -->
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                            Posisi Tampilan Beranda <span class="text-red-500">*</span>
                        </label>
                        <select name="position" id="position"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('position') border-red-500 @enderror">
                            <option value="">Regular (Tidak Ditampilkan di Beranda Utama)</option>
                            <option value="1" {{ old('position', $news->position ?? '') == 1 ? 'selected' : '' }}>
                                Position 1 - Featured (Tampilan Besar Kiri)
                            </option>
                            <option value="2" {{ old('position', $news->position ?? '') == 2 ? 'selected' : '' }}>
                                Position 2 - Priority (Tampilan Kanan Atas)
                            </option>
                            <option value="3" {{ old('position', $news->position ?? '') == 3 ? 'selected' : '' }}>
                                Position 3 - Priority (Tampilan Kanan Tengah/Bawah)
                            </option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle"></i> <strong>Maksimal 4 berita</strong> yang tampil di beranda: 1
                            Featured + 3 Priority. Jika kosong, berita terbaru akan diambil otomatis.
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
                    <button type="submit" id="submitBtn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        <span id="btnText">{{ isset($news) ? 'Update Berita' : 'Simpan Berita' }}</span>
                        <span id="btnLoading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...
                        </span>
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

    <!-- CKEditor 4 (full) -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script>
        let editorInstance;
        let editorInstanceEn;

        document.addEventListener('DOMContentLoaded', function () {
            const textarea = document.getElementById('content');
            const textareaEn = document.getElementById('content_en');

            const toolbarConfig = [
                { name: 'document', items: ['Source', '-', 'NewPage', 'Preview'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ];

            if (!textarea) {
                console.error('Textarea #content tidak ditemukan');
                return;
            }

            if (typeof CKEDITOR === 'undefined') {
                alert('CKEditor gagal dimuat. Silakan refresh halaman.');
                return;
            }

            editorInstance = CKEDITOR.replace('content', {
                height: 400,
                toolbar: toolbarConfig,
                allowedContent: true,
                extraAllowedContent: '*(*);*{*}',
                filebrowserUploadUrl: "{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}",
                filebrowserImageUploadUrl: "{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}",
                filebrowserUploadMethod: 'form',
                language: 'id',
                uiColor: '#f8f9fa'
            });

            if (textareaEn) {
                editorInstanceEn = CKEDITOR.replace('content_en', {
                    height: 400,
                    toolbar: toolbarConfig,
                    allowedContent: true,
                    extraAllowedContent: '*(*);*{*}',
                    filebrowserUploadUrl: "{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}",
                    filebrowserImageUploadUrl: "{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}",
                    filebrowserUploadMethod: 'form',
                    language: 'en',
                    uiColor: '#f8f9fa'
                });
            }

            // Pastikan textarea tersinkron saat submit
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');

            if (form) {
                form.addEventListener('submit', function () {
                    if (editorInstance && editorInstance.updateElement) {
                        editorInstance.updateElement();
                    }
                    if (editorInstanceEn && editorInstanceEn.updateElement) {
                        editorInstanceEn.updateElement();
                    }
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        if (btnText) btnText.classList.add('hidden');
                        if (btnLoading) btnLoading.classList.remove('hidden');
                    }
                });
            }
        });
    </script>

    <style>
        .cke_chrome {
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .cke_top {
            background: #f8f9fa;
            border-bottom: 1px solid #d1d5db;
        }

        .cke_contents {
            min-height: 400px;
            background: #ffffff;
        }
    </style>
@endsection