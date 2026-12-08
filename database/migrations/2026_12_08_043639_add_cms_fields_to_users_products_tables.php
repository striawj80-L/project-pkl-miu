<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->index();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->text('description')->nullable();
            $table->longText('details')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
        });

        DB::table('products')->whereNull('slug')->orderBy('id')->each(function (object $product): void {
            $slug = Str::slug($product->title) ?: 'product';

            DB::table('products')
                ->where('id', $product->id)
                ->update(['slug' => $slug.'-'.$product->id]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'description', 'details', 'image_path', 'is_published', 'sort_order']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};
