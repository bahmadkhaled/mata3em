<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['branch_id', 'is_active', 'sort_order'], 'categories_branch_active_sort_index');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->index(['category_id', 'is_available', 'sort_order'], 'menu_items_category_available_sort_index');
        });

        Schema::table('analytics', function (Blueprint $table) {
            $table->index(['branch_id', 'event', 'created_at'], 'analytics_branch_event_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_branch_active_sort_index');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropIndex('menu_items_category_available_sort_index');
        });

        Schema::table('analytics', function (Blueprint $table) {
            $table->dropIndex('analytics_branch_event_created_index');
        });
    }
};
