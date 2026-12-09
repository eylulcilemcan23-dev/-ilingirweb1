<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->unsignedInteger('payment_revision')->default(0);
        });

        Schema::create('finance_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->string('kind', 10);
            $table->string('category', 30);
            $table->string('payment_method', 12)->nullable();
            $table->unsignedInteger('amount_minor');
            $table->date('occurred_on');
            $table->string('description', 500);
            $table->timestamp('voided_at')->nullable();
            $table->timestamps();
            $table->index(['occurred_on', 'kind']);
        });

        Schema::create('payment_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->json('before');
            $table->json('after');
            $table->string('reason', 500);
            $table->timestamp('created_at');
        });

        DB::table('finance_entries')->insertUsing(
            ['service_request_id', 'kind', 'category', 'payment_method', 'amount_minor', 'occurred_on', 'description', 'created_at', 'updated_at'],
            DB::table('service_requests')
                ->where('status', 'completed')->whereNotNull('paid_at')->where('amount_minor', '>', 0)
                ->selectRaw("id, 'income', 'service', payment_method, amount_minor, DATE(paid_at), 'Servis tahsilatı', paid_at, paid_at"),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_corrections');
        Schema::dropIfExists('finance_entries');
        Schema::table('service_requests', fn (Blueprint $table) => $table->dropColumn('payment_revision'));
    }
};
