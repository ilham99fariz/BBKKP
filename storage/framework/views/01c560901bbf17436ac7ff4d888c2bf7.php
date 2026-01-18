

<?php $__env->startSection('title', isset($news) ? 'Edit Berita' : 'Tambah Berita'); ?>
<?php $__env->startSection('page-title', isset($news) ? 'Edit Berita' : 'Tambah Berita'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="<?php echo e(route('admin.news.index')); ?>" class="text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Berita
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <form action="<?php echo e(isset($news) ? route('admin.news.update', $news) : route('admin.news.store')); ?>" method="POST"
                enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php if(isset($news)): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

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
                                    value="<?php echo e(old('title.id', ($news->title_translations['id'] ?? $news->title ?? ''))); ?>"
                                    class="w-full px-3 py-2 border rounded" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Slug (ID)</label>
                                <input type="text" name="slug[id]" id="slug_id"
                                    value="<?php echo e(old('slug.id', ($news->slug_translations['id'] ?? $news->slug ?? ''))); ?>"
                                    class="w-full px-3 py-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Ringkasan / Excerpt (ID) <span
                                        class="text-red-500">*</span></label>
                                <textarea name="excerpt[id]" id="excerpt_id" rows="3"
                                    class="w-full px-3 py-2 border rounded"
                                    required><?php echo e(old('excerpt.id', ($news->excerpt_translations['id'] ?? $news->excerpt ?? ''))); ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Konten (ID) <span
                                        class="text-red-500">*</span></label>
                                <textarea name="content[id]" id="content_id" rows="8"
                                    class="w-full px-3 py-2 border rounded"
                                    required><?php echo e(old('content.id', ($news->content_translations['id'] ?? $news->content ?? ''))); ?></textarea>
                            </div>
                        </div>

                        <div class="p-4 lang-panel hidden" data-lang="en">
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Title (EN)</label>
                                <input type="text" name="title[en]" id="title_en"
                                    value="<?php echo e(old('title.en', ($news->title_translations['en'] ?? ''))); ?>"
                                    class="w-full px-3 py-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Slug (EN)</label>
                                <input type="text" name="slug[en]" id="slug_en"
                                    value="<?php echo e(old('slug.en', ($news->slug_translations['en'] ?? ''))); ?>"
                                    class="w-full px-3 py-2 border rounded">
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Excerpt (EN)</label>
                                <textarea name="excerpt[en]" id="excerpt_en" rows="3"
                                    class="w-full px-3 py-2 border rounded"><?php echo e(old('excerpt.en', ($news->excerpt_translations['en'] ?? ''))); ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700">Content (EN)</label>
                                <textarea name="content[en]" id="content_en" rows="8"
                                    class="w-full px-3 py-2 border rounded"><?php echo e(old('content.en', ($news->content_translations['en'] ?? ''))); ?></textarea>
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
                            value="<?php echo e(old('author', $news->author ?? (Auth::check() ? Auth::user()->name : ''))); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Nama penulis" required>
                        <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Position -->
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                            Posisi Tampilan Beranda <span class="text-red-500">*</span>
                        </label>
                        <select name="position" id="position"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value="">Regular (Tidak Ditampilkan di Beranda Utama)</option>
                            <option value="1" <?php echo e(old('position', $news->position ?? '') == 1 ? 'selected' : ''); ?>>
                                Position 1 - Featured (Tampilan Besar Kiri)
                            </option>
                            <option value="2" <?php echo e(old('position', $news->position ?? '') == 2 ? 'selected' : ''); ?>>
                                Position 2 - Priority (Tampilan Kanan Atas)
                            </option>
                            <option value="3" <?php echo e(old('position', $news->position ?? '') == 3 ? 'selected' : ''); ?>>
                                Position 3 - Priority (Tampilan Kanan Tengah/Bawah)
                            </option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle"></i> <strong>Maksimal 4 berita</strong> yang tampil di beranda: 1
                            Featured + 3 Priority. Jika kosong, berita terbaru akan diambil otomatis.
                        </p>
                        <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Gambar Berita
                    </label>

                    <?php if(isset($news) && $news->image): ?>
                        <div class="mb-4">
                            <img src="<?php echo e(Storage::url($news->image)); ?>" alt="Current image"
                                class="h-48 w-auto rounded-lg shadow-md">
                            <p class="text-xs text-gray-500 mt-2">Gambar saat ini</p>
                        </div>
                    <?php endif; ?>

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

                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Published At -->
                <div class="mb-6">
                    <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Publikasi <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" name="published_at" id="published_at"
                        value="<?php echo e(old('published_at', isset($news) && $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'))); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['published_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required>
                    <?php $__errorArgs = ['published_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Status -->
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_published" value="1" <?php echo e(old('is_published', $news->is_published ?? true) ? 'checked' : ''); ?>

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
                    <a href="<?php echo e(route('admin.news.index')); ?>"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Batal
                    </a>
                    <button type="submit" id="submitBtn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        <span id="btnText"><?php echo e(isset($news) ? 'Update Berita' : 'Simpan Berita'); ?></span>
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
        // Language tab switching and slug auto-generation
        document.addEventListener('DOMContentLoaded', function () {
            // Tabs
            document.querySelectorAll('[data-lang-tab]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const lang = btn.getAttribute('data-lang-tab');
                    document.querySelectorAll('.lang-panel').forEach(p => p.classList.add('hidden'));
                    document.querySelector(`.lang-panel[data-lang="${lang}"]`).classList.remove('hidden');
                });
            });

            // Slugify helper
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

            // Initialize CKEditor instances for both language content areas if present
            if (typeof CKEDITOR === 'undefined') {
                console.warn('CKEditor gagal dimuat.');
                return;
            }

            const editors = {};
            ['content_id', 'content_en'].forEach(id => {
                if (document.getElementById(id)) {
                    try {
                        editors[id] = CKEDITOR.replace(id, {
                            height: 400,
                            allowedContent: true,
                            extraAllowedContent: '*(*);*{*}',
                            filebrowserUploadUrl: "<?php echo e(route('admin.news.upload-image')); ?>?_token=<?php echo e(csrf_token()); ?>",
                            filebrowserUploadMethod: 'form',
                            language: 'id',
                            uiColor: '#f8f9fa'
                        });
                    } catch (e) {
                        console.error('CKEditor init error for', id, e);
                    }
                }
            });

            // Form submit: update all editor elements and show loading
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');

            if (form) {
                form.addEventListener('submit', function () {
                    Object.values(editors).forEach(inst => {
                        if (inst && inst.updateElement) inst.updateElement();
                    });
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\alamak\resources\views/admin/news/form.blade.php ENDPATH**/ ?>