@extends('layouts.admin')

@section('title', 'Edit Konten - Admin Panel')
@section('page-title', 'Edit Konten: ' . ucfirst(str_replace('-', ' ', $type)))

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.page-content.update', ['type' => $type, 'page' => $page]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Halaman *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                            required>
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug (URL)</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $page->slug) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('slug') border-red-500 @enderror"
                            placeholder="kosongkan untuk auto-generate dari judul">
                        <p class="text-sm text-gray-500 mt-1">Format: huruf-kecil-dan-tanpa-spasi</p>
                        @error('slug')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select id="category" name="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('category') border-red-500 @enderror"
                            required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('category', $page->category) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                            <input type="number" id="sort_order" name="sort_order"
                                value="{{ old('sort_order', $page->sort_order) }}" min="0"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sort_order') border-red-500 @enderror">
                            @error('sort_order')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="is_active" name="is_active" value="1"
                                {{ old('is_active', $page->is_active) ? 'checked' : '' }}
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Aktifkan halaman
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="hero_title" class="block text-sm font-medium text-gray-700 mb-2">Judul Hero</label>
                        <input type="text" id="hero_title" name="hero_title"
                            value="{{ old('hero_title', $page->hero_title) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 mb-2">Subjudul Hero</label>
                        <textarea id="hero_subtitle" name="hero_subtitle" rows="2"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
                    </div>

                    <div>
                        <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Hero</label>
                        @if ($page->hero_image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($page->hero_image) }}" alt="Hero Image"
                                    class="h-32 w-auto rounded">
                                <p class="text-sm text-gray-600 mt-1">Gambar saat ini</p>
                            </div>
                        @endif
                        <input type="file" id="hero_image" name="hero_image" accept=".jpeg,.jpg,.png,.gif,.webp"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 8MB</p>
                    </div>

                    <div>
                        <label for="attachment_files" class="block text-sm font-medium text-gray-700 mb-2">File Lampiran (PDF/Dokumen) - Bisa Lebih Dari 1</label>
                        
                        <!-- Existing Attachments -->
                        @if ($page->attachments->count() > 0)
                            <div class="mb-4 space-y-2">
                                <p class="text-sm font-medium text-gray-700">File yang ada saat ini:</p>
                                @foreach ($page->attachments as $attachment)
                                    <div class="flex items-center justify-between p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                        <div class="flex items-center">
                                            @php
                                                $mimeType = $attachment->mime_type;
                                                $icon = 'fas fa-file';
                                                $iconColor = 'text-gray-500';
                                                
                                                if (strpos($mimeType, 'pdf') !== false) {
                                                    $icon = 'fas fa-file-pdf';
                                                    $iconColor = 'text-red-600';
                                                } elseif (strpos($mimeType, 'word') !== false || strpos($mimeType, 'document') !== false) {
                                                    $icon = 'fas fa-file-word';
                                                    $iconColor = 'text-blue-600';
                                                } elseif (strpos($mimeType, 'spreadsheet') !== false || strpos($mimeType, 'excel') !== false) {
                                                    $icon = 'fas fa-file-excel';
                                                    $iconColor = 'text-green-600';
                                                } elseif (strpos($mimeType, 'presentation') !== false) {
                                                    $icon = 'fas fa-file-powerpoint';
                                                    $iconColor = 'text-orange-600';
                                                }
                                            @endphp
                                            <i class="{{ $icon }} {{ $iconColor }} text-xl mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $attachment->original_name }}</p>
                                                <p class="text-xs text-gray-500">{{ round($attachment->file_size / 1024 / 1024, 2) }} MB</p>
                                            </div>
                                        </div>
                                                     <button type="button" onclick="openPdfPreview('{{ $attachment->getFileUrlAttribute() }}')"
                                                         class="text-xs text-blue-600 hover:text-blue-800 bg-transparent border-0 p-0">Preview</button>
                                    </div>
                                @endforeach
                                <p class="text-xs text-gray-500 mt-2">Untuk mengganti file, upload file baru di bawah. File lama akan otomatis terhapus.</p>
                            </div>
                        @endif

                        <!-- Atau tampilkan old attachment_file jika ada -->
                        @if ($page->attachment_file && $page->attachments->count() == 0)
                            <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-file-pdf text-red-600 text-2xl mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $page->attachment_name ?: basename($page->attachment_file) }}</p>
                                        <a href="{{ Storage::url($page->attachment_file) }}" target="_blank" 
                                           class="text-xs text-blue-600 hover:text-blue-800">Lihat file</a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <input type="file" id="attachment_files" name="attachment_files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX. Maksimal 50MB per file</p>
                        <div id="file-preview" class="mt-3 space-y-2"></div>
                        @error('attachment_files')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <script>
                        document.getElementById('attachment_files').addEventListener('change', function(e) {
                            const preview = document.getElementById('file-preview');
                            preview.innerHTML = '';
                            
                            Array.from(this.files).forEach(file => {
                                const size = (file.size / 1024 / 1024).toFixed(2);
                                const div = document.createElement('div');
                                div.className = 'flex items-center gap-2 p-2 bg-blue-50 rounded';
                                div.innerHTML = `
                                    <i class="fas fa-file-pdf text-red-500"></i>
                                    <span class="text-sm font-medium">${file.name}</span>
                                    <span class="text-xs text-gray-500">(${size}MB)</span>
                                `;
                                preview.appendChild(div);
                            });
                        });
                    </script>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Konten Halaman</label>
                        <textarea id="content" name="content" rows="20"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content') border-red-500 @enderror">{{ old('content', $page->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.page-content.index', ['type' => $type, 'category' => $page->category]) }}"
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Update Konten
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Styles for Accordion & Tabs -->
    <style>
        /* Custom Tabs Preview */
        .custom-tabs { width: 100%; margin: 28px 0; font-family: 'Inter', system-ui, sans-serif; }
        .custom-tabs .tab-buttons { display: flex; flex-wrap: wrap; gap: 8px; background: transparent; padding: 0; margin-bottom: 20px; }
        .custom-tabs .tab-btn { padding: 14px 28px; cursor: pointer; border: none; background: #f1f5f9; color: #64748b; font-weight: 500; font-size: 14px; border-radius: 50px; transition: all 0.3s ease; }
        .custom-tabs .tab-btn:hover { color: #3b82f6; background: #e0e7ff; transform: translateY(-2px); }
        .custom-tabs .tab-btn.active { color: white; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); box-shadow: 0 4px 15px rgba(59, 130, 246, 0.35); font-weight: 600; }
        .custom-tabs .tab-panel { display: none; padding: 32px; background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .custom-tabs .tab-panel.active { display: block; }
        
        /* Custom Accordion Preview */
        .custom-accordion { width: 100%; margin: 28px 0; display: flex; flex-direction: column; gap: 12px; }
        .custom-accordion .accordion-item { border: none; background: white; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden; }
        .custom-accordion .accordion-header { display: flex; align-items: center; width: 100%; padding: 20px 24px; padding-right: 60px; background: white; cursor: pointer; font-weight: 600; color: #334155; border: none; text-align: left; font-size: 15px; position: relative; transition: all 0.3s ease; }
        .custom-accordion .accordion-header:hover { color: #3b82f6; }
        .custom-accordion .accordion-header::after { content: ""; position: absolute; right: 24px; top: 50%; width: 10px; height: 10px; border-right: 2.5px solid #94a3b8; border-bottom: 2.5px solid #94a3b8; transform: translateY(-70%) rotate(45deg); transition: all 0.3s ease; }
        .custom-accordion .accordion-header.active::after { transform: translateY(-30%) rotate(-135deg); border-color: #3b82f6; }
        .custom-accordion .accordion-header.active { color: #3b82f6; background: linear-gradient(to right, #eff6ff, #ffffff); }
        .custom-accordion .accordion-header span, .custom-accordion .accordion-header font { pointer-events: none; }
        .custom-accordion .accordion-body { max-height: 0; overflow: hidden; padding: 0 24px; background: #f8fafc; transition: all 0.4s ease; }
        .custom-accordion .accordion-body.active { max-height: 2000px; padding: 20px 24px 24px; }
        
        /* Table Preview */
        #content-preview table { width: 100%; border-collapse: collapse; margin: 20px 0; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
        #content-preview table tr:first-child td { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; font-weight: 600; }
        #content-preview table td { padding: 14px 16px; border: 1px solid #e2e8f0; }
    </style>

    <!-- CKEditor 4 -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.dtd.$removeEmpty['iframe'] = false;
        
        var editor = CKEDITOR.replace('content', {
            height: 500,
            language: 'id',
            filebrowserImageUploadUrl: '{{ route("admin.page-content.upload", ["type" => $type]) }}?_token={{ csrf_token() }}',
            filebrowserUploadUrl: '{{ route("admin.page-content.upload", ["type" => $type]) }}?_token={{ csrf_token() }}',
            filebrowserBrowseUrl: '{{ route("admin.page-content.upload", ["type" => $type]) }}?_token={{ csrf_token() }}',
            filebrowserUploadMethod: 'form',
            allowedContent: true,
            extraAllowedContent: 'iframe[*]{*}(*);table[*]{*}(*);thead[*]{*}(*);tbody[*]{*}(*);tr[*]{*}(*);th[*]{*}(*);td[*]{*}(*);div[*]{*}(*);button[*]{*}(*);a[*]{*}(*)',
            removePlugins: 'iframe',
            extraPlugins: '',
            bodyClass: 'ckeditor-content',
            on: {
                instanceReady: function (evt) {
                    evt.editor.document.appendStyleText(
                        '.ckeditor-content img{display:inline-block;margin:0 16px 16px 0;height:auto;max-width:100%;}' +
                        '.ckeditor-content figure{display:inline-block;margin:0 16px 16px 0;}' +
                        '.ckeditor-content p{overflow:visible;}'
                    );
                }
            },
            toolbar: [
                { name: 'document', items: ['Source', '-', 'NewPage', 'Preview', 'Print'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
            // Custom config untuk file upload
            filebrowserWindowWidth: '800',
            filebrowserWindowHeight: '600'
        });

        // Initialize accordion in preview
        function initPreviewComponents() {
            // Tabs
            document.querySelectorAll('#content-preview .custom-tabs').forEach(function(tabContainer) {
                const buttons = tabContainer.querySelectorAll('.tab-btn');
                const panels = tabContainer.querySelectorAll('.tab-panel');
                
                buttons.forEach(function(btn, index) {
                    btn.onclick = function() {
                        buttons.forEach(b => b.classList.remove('active'));
                        panels.forEach(p => p.classList.remove('active'));
                        btn.classList.add('active');
                        if (panels[index]) panels[index].classList.add('active');
                    };
                });
                
                if (!tabContainer.querySelector('.tab-btn.active') && buttons.length > 0) {
                    buttons[0].classList.add('active');
                    if (panels[0]) panels[0].classList.add('active');
                }
            });
            
            // Accordions
            document.querySelectorAll('#content-preview .custom-accordion').forEach(function(accordion) {
                accordion.onclick = function(e) {
                    let header = e.target.closest('.accordion-header');
                    if (!header) return;
                    
                    const allHeaders = accordion.querySelectorAll('.accordion-header');
                    const allBodies = accordion.querySelectorAll('.accordion-body');
                    const body = header.nextElementSibling;
                    const isActive = header.classList.contains('active');
                    
                    allHeaders.forEach(h => h.classList.remove('active'));
                    allBodies.forEach(b => b.classList.remove('active'));
                    
                    if (!isActive) {
                        header.classList.add('active');
                        if (body && body.classList.contains('accordion-body')) {
                            body.classList.add('active');
                        }
                    }
                };
            });
        }
    </script>
@endsection

@push('scripts')
    <!-- Admin PDF Preview Modal (Halal Center style) -->
    <div id="adminPdfModal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl h-[90vh] relative overflow-hidden flex flex-col">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">PDF Preview</h3>
                <div class="flex items-center gap-2">
                    <button id="adminPdfDownloadBtn" type="button" class="hidden sm:inline-flex items-center px-3 py-1 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                        <i class="fas fa-download mr-2"></i>Save
                    </button>
                    <button id="adminPdfOpenBtn" onclick="adminOpenPdfInNewTab()" class="inline-flex items-center px-3 py-1 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                        <i class="fas fa-external-link-alt mr-2"></i>Open
                    </button>
                    <button onclick="adminClosePdfPreview()" class="flex-shrink-0 inline-flex items-center justify-center h-8 w-8 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <iframe id="adminPdfFrame" src="" class="flex-1 w-full" style="border: none;"></iframe>
        </div>
    </div>

    <script>
        let adminCurrentPdfUrl = null;
        function openPdfPreview(url) {
            // reuse same function name for front-end; admin view will call this
            adminCurrentPdfUrl = url;
            const frame = document.getElementById('adminPdfFrame');
            frame.src = url + '#zoom=100';
            document.getElementById('adminPdfModal').classList.remove('hidden');

            const dl = document.getElementById('adminPdfDownloadBtn');
            const openBtn = document.getElementById('adminPdfOpenBtn');
            if (dl) {
                dl.classList.remove('hidden');
                dl.onclick = function (e) { e.preventDefault(); adminDownloadPdf(); };
            }
            if (openBtn) openBtn.dataset.url = url;
        }

        function adminClosePdfPreview() {
            adminCurrentPdfUrl = null;
            document.getElementById('adminPdfModal').classList.add('hidden');
            const frame = document.getElementById('adminPdfFrame'); if (frame) frame.src = '';
            const dl = document.getElementById('adminPdfDownloadBtn'); if (dl) { dl.classList.add('hidden'); dl.onclick = null; }
        }

        function adminOpenPdfInNewTab() {
            const url = adminCurrentPdfUrl || document.getElementById('adminPdfOpenBtn').dataset.url; if (!url) return; window.open(url, '_blank', 'noopener');
        }

        async function adminDownloadPdf() {
            const url = adminCurrentPdfUrl || document.getElementById('adminPdfOpenBtn').dataset.url; if (!url) return;
            try {
                const resp = await fetch(url, { method: 'GET', mode: 'cors' }); if (!resp.ok) throw new Error('Network response was not ok');
                const blob = await resp.blob(); const filename = (url.split('/').pop() || 'document.pdf').split('?')[0]; const blobUrl = URL.createObjectURL(blob);
                const a = document.createElement('a'); a.href = blobUrl; a.download = filename; document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(blobUrl), 20000);
            } catch (err) { console.warn('Admin programmatic download failed, opening in new tab. Error:', err); window.open(url, '_blank', 'noopener'); }
        }
    </script>
@endpush

