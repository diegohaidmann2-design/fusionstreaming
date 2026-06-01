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
        Schema::table('blog_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('blog_posts', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            if (!Schema::hasColumn('blog_posts', 'author_id')) {
                $table->foreignId('author_id')->nullable()->after('category_id')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('blog_posts', 'meta_data')) {
                $table->json('meta_data')->nullable()->after('featured_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            if (Schema::hasColumn('blog_posts', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
            if (Schema::hasColumn('blog_posts', 'author_id')) {
                $table->dropForeign(['author_id']);
                $table->dropColumn('author_id');
            }
            if (Schema::hasColumn('blog_posts', 'meta_data')) {
                $table->dropColumn('meta_data');
            }
        });
    }
};
