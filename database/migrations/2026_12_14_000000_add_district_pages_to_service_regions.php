<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_regions', function (Blueprint $table) {
            $table->string('slug', 120)->nullable()->unique();
            $table->boolean('has_page')->default(false);
            $table->text('page_text')->nullable();
        });

        $used = [];
        foreach (DB::table('service_regions')->orderBy('id')->get(['id', 'district']) as $row) {
            $base = Str::slug($row->district) ?: 'bolge';
            $slug = $base;
            for ($i = 2; in_array($slug, $used, true); $i++) {
                $slug = $base.'-'.$i;
            }
            $used[] = $slug;
            DB::table('service_regions')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('service_regions', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'has_page', 'page_text']);
        });
    }
};
