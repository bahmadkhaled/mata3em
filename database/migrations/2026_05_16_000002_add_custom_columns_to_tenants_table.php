<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('slug')->unique()->after('name');
            $table->string('phone')->nullable()->after('slug');
            $table->string('logo')->nullable()->after('phone');
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete()->after('logo');
            $table->timestamp('trial_ends_at')->nullable()->after('plan_id');
            $table->boolean('is_active')->default(true)->after('trial_ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropForeign(['plan_id']);
            $table->dropColumn([
                'name',
                'slug',
                'phone',
                'logo',
                'plan_id',
                'trial_ends_at',
                'is_active',
            ]);
        });
    }
};
