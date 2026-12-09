<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->string('price', 100)->nullable();
            $table->string('seo_title', 100)->nullable();
            $table->string('seo_description', 200)->nullable();
            $table->string('seo_image')->nullable();
        });

        Schema::create('service_regions', function (Blueprint $table) {
            $table->id();
            $table->string('province', 100);
            $table->string('district', 100);
            $table->string('neighborhood', 100)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('customer_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('display_name', 100);
            $table->text('body');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->json('data');
            $table->timestamps();
        });

        Schema::create('admin_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 30);
            $table->string('subject', 160);
            $table->timestamp('created_at');
        });

        $now = now();
        foreach (array_keys(config('site.regions')) as $position => $district) {
            DB::table('service_regions')->insert([
                'province' => 'İstanbul', 'district' => $district, 'position' => $position,
                'is_demo' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        DB::table('site_settings')->insert([
            'id' => 1,
            'data' => json_encode(['questions' => collect(config('site.questions'))->map(
                fn ($answer, $question) => compact('question', 'answer'),
            )->values()->all()], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activities');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('customer_reviews');
        Schema::dropIfExists('service_regions');
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['image', 'price', 'seo_title', 'seo_description', 'seo_image']));
    }
};
