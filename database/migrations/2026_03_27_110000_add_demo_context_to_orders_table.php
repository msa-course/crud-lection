<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('demo_context', 32)->nullable()->after('comment');
            $table->index('demo_context');
            $table->dropUnique('orders_order_number_unique');
            $table->unique(['order_number', 'demo_context'], 'orders_order_number_demo_context_unique');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropUnique('orders_order_number_demo_context_unique');
            $table->unique('order_number');
            $table->dropIndex(['demo_context']);
            $table->dropColumn('demo_context');
        });
    }
};
