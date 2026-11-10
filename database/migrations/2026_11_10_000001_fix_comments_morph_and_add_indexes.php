<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE comments MODIFY commentable_type VARCHAR(255) NOT NULL');
        }

        Schema::table('comments', function (Blueprint $table) {
            $table->index(['commentable_type', 'commentable_id'], 'comments_commentable_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'published_at'], 'products_status_published_index');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->index(['position', 'status'], 'banners_position_status_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('order_status', 'orders_order_status_index');
        });
    }

    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_commentable_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_published_index');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex('banners_position_status_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_order_status_index');
        });
    }
};
