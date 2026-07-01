<?php

use App\Models\Category;
use App\Models\Ebook;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $ebooks = Ebook::whereNotNull('category')
            ->where('category', '<>', '')
            ->whereNull('category_id')
            ->get();

        foreach ($ebooks as $ebook) {
            $slug = Str::slug($ebook->category);
            $category = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $ebook->category,
                    'slug' => $slug,
                ]
            );
            $ebook->category_id = $category->id;
            $ebook->saveQuietly();
        }
    }

    public function down(): void
    {
        Ebook::query()->update(['category_id' => null]);
        Category::query()->delete();
    }
};
