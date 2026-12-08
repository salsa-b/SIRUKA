<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'nim_nip')) {
                    $table->string('nim_nip', 30)->nullable()->after('email');
                }
                if (! Schema::hasColumn('users', 'no_hp')) {
                    $table->string('no_hp', 20)->nullable()->after('nim_nip');
                }
                if (! Schema::hasColumn('users', 'role')) {
                    $table->enum('role', ['admin', 'peminjam'])->default('peminjam')->after('no_hp');
                }
            });
        }
    }

    public function down(): void
    {
        // Non-destructive forward migration
    }
};
