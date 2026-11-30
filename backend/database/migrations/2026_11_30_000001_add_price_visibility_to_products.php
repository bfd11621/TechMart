<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'price_includes_vat')) {
                $table->boolean('price_includes_vat')->default(true)->after('cost_price');
            }
            if (!Schema::hasColumn('products', 'price_visible')) {
                $table->boolean('price_visible')->default(true)->after('price_includes_vat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'price_visible')) {
                $table->dropColumn('price_visible');
            }
            if (Schema::hasColumn('products', 'price_includes_vat')) {
                $table->dropColumn('price_includes_vat');
            }
        });
    }
};
