<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->string('read_token', 64)->nullable()->unique()->after('sort_order');
        });

        // Isi token untuk data yang sudah ada
        \App\Models\Ebook::whereNull('read_token')->each(function ($ebook) {
            $ebook->updateQuietly([
                'read_token' => hash('sha256', $ebook->id . $ebook->title . Str::random(16)),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->dropColumn('read_token');
        });
    }
};
