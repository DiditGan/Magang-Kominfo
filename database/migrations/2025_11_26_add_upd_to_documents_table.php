<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah kolom sudah ada sebelum menambahkan
        if (!Schema::hasColumn('documents', 'upd')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->string('upd')->nullable()->after('document_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'upd')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('upd');
            });
        }
    }
};
