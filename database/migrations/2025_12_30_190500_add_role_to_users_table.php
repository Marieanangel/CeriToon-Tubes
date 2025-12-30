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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('email');
        });
        
        // Update existing admin
        DB::table('users')->where('email', 'admin@mail.com')->update(['role' => 'admin']);
        // Assuming ID 2 is also admin based on context of context, or maybe just dev? 
        // User didn't specify ID 2 role explicitly, but "Tambahkan role... [list]".
        // Usually ID 1 is admin. I'll stick to ID 1 for now. 
        // Actually user listed ID 2 "Ananda Bintang" maybe dev.
        // I will just set ID 1 as admin for sure.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
