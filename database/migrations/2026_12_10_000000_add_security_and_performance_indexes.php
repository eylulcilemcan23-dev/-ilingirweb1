<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('app_authentication_secret')->nullable();
            $table->text('app_authentication_recovery_codes')->nullable();
        });

        Schema::table('services', fn (Blueprint $table) => $table->index(['is_published', 'position'], 'services_site_listing_index'));
        Schema::table('service_regions', fn (Blueprint $table) => $table->index(['is_active', 'position'], 'service_regions_site_listing_index'));
        Schema::table('customer_reviews', fn (Blueprint $table) => $table->index(['is_published', 'created_at'], 'customer_reviews_published_index'));
        Schema::table('admin_activities', fn (Blueprint $table) => $table->index('created_at'));
    }

    public function down(): void
    {
        Schema::table('admin_activities', fn (Blueprint $table) => $table->dropIndex(['created_at']));
        Schema::table('customer_reviews', fn (Blueprint $table) => $table->dropIndex('customer_reviews_published_index'));
        Schema::table('service_regions', fn (Blueprint $table) => $table->dropIndex('service_regions_site_listing_index'));
        Schema::table('services', fn (Blueprint $table) => $table->dropIndex('services_site_listing_index'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['app_authentication_secret', 'app_authentication_recovery_codes']));
    }
};
