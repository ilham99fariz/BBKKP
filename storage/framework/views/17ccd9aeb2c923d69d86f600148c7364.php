

<?php $__env->startSection('title', 'Edit Konten - Admin Panel'); ?>
<?php $__env->startSection('page-title', 'Edit Konten: ' . ucfirst(str_replace('-', ' ', $type))); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <form action="<?php echo e(route('admin.page-content.update', ['type' => $type, 'page' => $page])); ?>" method="POST"
                enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Halaman *</label>
                        <input type="text" id="title" name="title" value="<?php echo e(old('title', $page->title)); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug (URL)</label>
                        <input type="text" id="slug" name="slug" value="<?php echo e(old('slug', $page->slug)); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="kosongkan untuk auto-generate dari judul">
                        <p class="text-sm text-gray-500 mt-1">Format: huruf-kecil-dan-tanpa-spasi</p>
                        <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select id="category" name="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                            <option value="">Pilih Kategori</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>"
                                    <?php echo e(old('category', $page->category) == $key ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                            <input type="number" id="sort_order" name="sort_order"
                                value="<?php echo e(old('sort_order', $page->sort_order)); ?>" min="0"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['sort_order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['sort_order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="is_active" name="is_active" value="1"
                                <?php echo e(old('is_active', $page->is_active) ? 'checked' : ''); ?>

                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Aktifkan halaman
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="hero_title" class="block text-sm font-medium text-gray-700 mb-2">Judul Hero</label>
                        <input type="text" id="hero_title" name="hero_title"
                            value="<?php echo e(old('hero_title', $page->hero_title)); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 mb-2">Subjudul Hero</label>
                        <textarea id="hero_subtitle" name="hero_subtitle" rows="2"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo e(old('hero_subtitle', $page->hero_subtitle)); ?></textarea>
                    </div>

                    <div>
                        <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Hero</label>
                        <?php if($page->hero_image): ?>
                            <div class="mb-2">
                                <img src="<?php echo e(Storage::url($page->hero_image)); ?>" alt="Hero Image"
                                    class="h-32 w-auto rounded">
                                <p class="text-sm text-gray-600 mt-1">Gambar saat ini</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="hero_image" name="hero_image" accept=".jpeg,.jpg,.png,.gif,.webp"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 8MB</p>
                    </div>

                    <div>
                        <label for="attachment_files" class="block text-sm font-medium text-gray-700 mb-2">File Lampiran (PDF/Dokumen) - Bisa Lebih Dari 1</label>
                        
                        <!-- Existing Attachments -->
                        <?php if($page->attachments->count() > 0): ?>
                            <div class="mb-4 space-y-2">
                                <p class="text-sm font-medium text-gray-700">File yang ada saat ini:</p>
                                <?php $__currentLoopData = $page->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                        <div class="flex items-center">
                                            <?php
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
                                            ?>
                                            <i class="<?php echo e($icon); ?> <?php echo e($iconColor); ?> text-xl mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900"><?php echo e($attachment->original_name); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo e(round($attachment->file_size / 1024 / 1024, 2)); ?> MB</p>
                                            </div>
                                        </div>
                                        <a href="<?php echo e($attachment->getFileUrlAttribute()); ?>" target="_blank" 
                                           class="text-xs text-blue-600 hover:text-blue-800">Lihat</a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <p class="text-xs text-gray-500 mt-2">Untuk mengganti file, upload file baru di bawah. File lama akan otomatis terhapus.</p>
                            </div>
                        <?php endif; ?>

                        <!-- Atau tampilkan old attachment_file jika ada -->
                        <?php if($page->attachment_file && $page->attachments->count() == 0): ?>
                            <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-file-pdf text-red-600 text-2xl mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900"><?php echo e($page->attachment_name ?: basename($page->attachment_file)); ?></p>
                                        <a href="<?php echo e(Storage::url($page->attachment_file)); ?>" target="_blank" 
                                           class="text-xs text-blue-600 hover:text-blue-800">Lihat file</a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" id="attachment_files" name="attachment_files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX. Maksimal 50MB per file</p>
                        <div id="file-preview" class="mt-3 space-y-2"></div>
                        <?php $__errorArgs = ['attachment_files'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('content', $page->content)); ?></textarea>
                        <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="<?php echo e(route('admin.page-content.index', ['type' => $type, 'category' => $page->category])); ?>"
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
            filebrowserImageUploadUrl: '<?php echo e(route("admin.page-content.upload", ["type" => $type])); ?>?_token=<?php echo e(csrf_token()); ?>',
            filebrowserUploadUrl: '<?php echo e(route("admin.page-content.upload", ["type" => $type])); ?>?_token=<?php echo e(csrf_token()); ?>',
            filebrowserBrowseUrl: '<?php echo e(route("admin.page-content.upload", ["type" => $type])); ?>?_token=<?php echo e(csrf_token()); ?>',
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\alamak\resources\views/admin/page-content/edit.blade.php ENDPATH**/ ?>