<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('cart_token');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->string('cart_token')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('cart_token');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->string('cart_token');
        });
    }
};
