<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 16)->unique();
            $table->string('district', 100);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->ulid('number')->unique();
            $table->uuid('submission_key')->nullable()->unique();
            $table->string('fingerprint', 64)->nullable()->index();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_title');
            $table->string('name', 120);
            $table->string('phone', 16);
            $table->string('district', 100);
            $table->text('address');
            $table->text('description')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->timestamp('privacy_acknowledged_at')->nullable();
            $table->string('source', 12);
            $table->string('status', 16)->index();
            $table->text('cancel_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->unsignedInteger('amount_minor')->nullable();
            $table->string('payment_method', 12)->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('service_request_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 16);
            $table->timestamp('created_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('service_request_events');
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('customers');
    }
};
