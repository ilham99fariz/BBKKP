<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'title_translations')) {
                $table->json('title_translations')->nullable()->after('title');
            }
            if (!Schema::hasColumn('news', 'slug_translations')) {
                $table->json('slug_translations')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('news', 'excerpt_translations')) {
                $table->json('excerpt_translations')->nullable()->after('excerpt');
            }
            if (!Schema::hasColumn('news', 'content_translations')) {
                $table->json('content_translations')->nullable()->after('content');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'title_translations')) {
                $table->dropColumn('title_translations');
            }
            if (Schema::hasColumn('news', 'slug_translations')) {
                $table->dropColumn('slug_translations');
            }
            if (Schema::hasColumn('news', 'excerpt_translations')) {
                $table->dropColumn('excerpt_translations');
            }
            if (Schema::hasColumn('news', 'content_translations')) {
                $table->dropColumn('content_translations');
            }
        });
    }
};
