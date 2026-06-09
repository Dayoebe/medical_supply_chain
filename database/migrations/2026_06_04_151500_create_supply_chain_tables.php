<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->index();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::create('drug_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('dosage_form')->nullable();
            $table->string('strength')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('drug_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('license_number')->unique();
            $table->string('license_type')->default('manufacturing');
            $table->timestamp('issued_at')->nullable();
            $table->date('expires_at');
            $table->string('status')->default('active')->index();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('manufacturer_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('batch_number')->unique();
            $table->date('manufacture_date');
            $table->date('expiry_date');
            $table->unsignedInteger('quantity');
            $table->string('status')->default('created')->index();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('medicine_units', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('drug_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('manufacturer_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('current_owner_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->string('status')->default('created')->index();
            $table->string('qr_code_path')->nullable();
            $table->string('sold_to_name')->nullable();
            $table->timestamp('sold_at')->nullable();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('to_organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->string('recipient_name')->nullable();
            $table->foreignId('initiated_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('accepted_at')->nullable();
            $table->string('status')->default('pending')->index();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('verification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('uuid_searched', 80)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('result_status')->index();
            $table->timestamps();
        });

        Schema::create('recalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_unit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('recalled_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('status')->default('active')->index();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('suspicious_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('uuid_searched', 80)->nullable()->index();
            $table->text('reason');
            $table->string('status')->default('open')->index();
            $table->string('event_hash', 64)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suspicious_reports');
        Schema::dropIfExists('recalls');
        Schema::dropIfExists('verification_logs');
        Schema::dropIfExists('transfers');
        Schema::dropIfExists('medicine_units');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('licenses');
        Schema::dropIfExists('drug_types');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('organization_id');
        });

        Schema::dropIfExists('organizations');
    }
};
