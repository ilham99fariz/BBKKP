<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update admin@balaiindustri.go.id to superadmin role
        DB::table('admins')
            ->where('email', 'admin@balaiindustri.go.id')
            ->update(['role' => 'superadmin']);

        // Update adminberitabbkkp@gmail.com to media role
        DB::table('admins')
            ->where('email', 'adminberitabbkkp@gmail.com')
            ->update(['role' => 'media']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset roles to superadmin
        DB::table('admins')
            ->whereIn('email', ['admin@balaiindustri.go.id', 'adminberitabbkkp@gmail.com'])
            ->update(['role' => 'superadmin']);
    }
};
