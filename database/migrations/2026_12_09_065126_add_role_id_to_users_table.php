<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        (new RoleSeeder)->run();

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
        });

        $roleMap = ['admin' => 'admin', 'author' => 'editor', 'reader' => 'user'];

        foreach ($roleMap as $oldRole => $roleName) {
            DB::table('users')
                ->where('role', $oldRole)
                ->update(['role_id' => DB::table('roles')->where('name', $roleName)->value('id')]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'author', 'reader'])->default('reader');
        });

        $roleMap = ['admin' => 'admin', 'editor' => 'author', 'user' => 'reader'];

        foreach ($roleMap as $roleName => $oldRole) {
            DB::table('users')
                ->where('role_id', DB::table('roles')->where('name', $roleName)->value('id'))
                ->update(['role' => $oldRole]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
    }
};
