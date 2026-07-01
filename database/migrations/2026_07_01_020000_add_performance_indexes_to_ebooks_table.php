<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('sort_order');
            $table->index('title');
            $table->index('author');
            $table->index('category');
            $table->index(['is_active', 'sort_order', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['sort_order']);
            $table->dropIndex(['title']);
            $table->dropIndex(['author']);
            $table->dropIndex(['category']);
            $table->dropIndex(['is_active', 'sort_order', 'created_at']);
        });
    }
};
