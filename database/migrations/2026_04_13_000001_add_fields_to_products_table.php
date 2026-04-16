<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock')->nullable()->after('image');
            $table->text('description')->nullable()->after('stock');
            $table->text('ingredients')->nullable()->after('description');
            $table->text('usage')->nullable()->after('ingredients');
            $table->boolean('contact_only')->default(false)->after('usage');
            $table->json('images')->nullable()->after('contact_only'); // additional images
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'description', 'ingredients', 'usage', 'contact_only', 'images']);
        });
    }
};
