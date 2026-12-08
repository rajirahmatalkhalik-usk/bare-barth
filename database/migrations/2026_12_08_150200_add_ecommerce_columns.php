<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->default('woody')->change();
            $table->string('top_notes')->nullable()->after('description');
            $table->string('heart_notes')->nullable()->after('top_notes');
            $table->string('base_notes')->nullable()->after('heart_notes');
            $table->boolean('is_featured')->default(false)->after('stock');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable()->after('user_id');
            $table->string('phone')->nullable()->after('recipient_name');
            $table->unsignedInteger('subtotal')->default(0)->after('phone');
            $table->unsignedInteger('discount')->default(0)->after('subtotal');
            $table->string('voucher_code')->nullable()->after('discount');
            $table->text('notes')->nullable()->after('shipping_cost');
            $table->boolean('stock_restored')->default(false)->after('status');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('image')->nullable()->after('comment');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', fn (Blueprint $table) => $table->dropColumn('image'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['recipient_name', 'phone', 'subtotal', 'discount', 'voucher_code', 'notes', 'stock_restored']));
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['top_notes', 'heart_notes', 'base_notes', 'is_featured']);
        });
    }
};
