# Bilingual News Image Persistence Fix

## Problem
Images uploaded in the English (content.en) CKEditor text area were disappearing after the form was saved.

## Root Cause
The issue was in how **CKEditor 4's file browser upload callback** was handled:

1. **Incorrect Response Format**: The original code returned a JSON response format meant for CKEditor 5's CKFinder adapter, not CKEditor 4's `filebrowserUploadUrl` endpoint.

2. **Missing Tab Sync**: When switching between language tabs (Indonesian/English), the CKEditor content wasn't being properly synced to the underlying textarea before switching.

3. **Incomplete Form Submission Sync**: The form's submit handler wasn't giving the content enough time to sync, and CKEditor instances weren't being properly updated element by element.

## Solution Implemented

### 1. **Fixed CKEditor 4 Upload Response Format** (`app/Http/Controllers/Admin/NewsController.php`)
   - Changed from JSON response to proper CKEditor 4 callback format
   - Uses `window.parent.CKEDITOR.tools.callFunction()` to properly notify CKEditor of successful uploads
   - Ensures both `content_id` and `content_en` editors can handle image uploads correctly

### 2. **Created CKEditor Upload Response View** (`resources/views/ckeditor-upload-response.blade.php`)
   - Proper JavaScript callback that CKEditor 4 expects
   - Passes the URL and any error messages back to the editor

### 3. **Enhanced Tab Switching Logic** (`resources/views/admin/news/form.blade.php`)
   - Before switching language tabs, all CKEditor instances now call `updateElement()` to sync their content back to the textareas
   - This ensures no data loss when switching between Indonesian and English editors

### 4. **Improved Form Submission Handling**
   - Added contentDom listener to ensure content is synced during paste/drop events
   - Added a small delay before showing loading state to ensure all content sync completes
   - All CKEditor instances properly update their source textareas before POST

## Files Modified
1. `app/Http/Controllers/Admin/NewsController.php` - Fixed `uploadImage()` method
2. `resources/views/admin/news/form.blade.php` - Enhanced CKEditor initialization and tab switching
3. `resources/views/ckeditor-upload-response.blade.php` - NEW: Proper CKEditor 4 callback response

## Testing
To verify the fix works:
1. Go to Admin → Berita (News)
2. Create or edit a news article
3. Switch to English tab
4. Add some text and insert an image
5. Switch back to Indonesian tab (should still work)
6. Save the news article
7. Re-open the same news article and check English tab - image should persist

## Technical Details
- **CKEditor 4 File Browser**: Uses `filebrowserUploadUrl` which expects a callback format, not JSON
- **Translation Arrays**: Both language contents are stored in `content_translations` as JSON: `{'id': '...', 'en': '...'}`
- **Form Fields**: The form uses `content[id]` and `content[en]` as textarea names that map to the translation arrays
- **Image Storage**: Images are stored in `storage/app/public/news-content/` directory

## Related Files
- News Model: `app/Models/News.php` - handles translation array casts
- News Controller: `app/Http/Controllers/Admin/NewsController.php` - handles CRUD operations
- News Form View: `resources/views/admin/news/form.blade.php` - bilingual editor UI
- News Routes: `routes/web.php` - defines the `admin.news.upload-image` route
