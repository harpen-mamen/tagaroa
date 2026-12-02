<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->string('status', 30)->default('open');
            $table->timestamps();
        });

        Schema::create('finance_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['name', 'type']);
        });

        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('budget_period_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('finance_category_id')->constrained()->restrictOnDelete();
            $table->string('type', 20);
            $table->date('transaction_date');
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('counterparty')->nullable();
            $table->string('status', 30)->default('draft');
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'transaction_date']);
        });

        Schema::create('transaction_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 20);
            $table->text('reason')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
            $table->index(['financial_transaction_id', 'decided_at']);
        });

        Schema::create('transaction_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('disk')->default('private');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code')->unique();
            $table->foreignId('inventory_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('brand_model')->nullable();
            $table->date('acquired_at')->nullable();
            $table->string('acquisition_source')->nullable();
            $table->decimal('acquisition_value', 15, 2)->nullable();
            $table->string('condition', 30)->default('good');
            $table->string('location')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'condition']);
        });

        Schema::create('inventory_loans', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('borrower_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('borrowed_at')->nullable();
            // MariaDB 10.4 rejects a non-null timestamp without a default.
            // The application workflow/form still requires this value for every loan.
            $table->timestamp('due_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('status', 30)->default('requested');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('purpose')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'due_at']);
        });

        Schema::create('inventory_loan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->restrictOnDelete();
            $table->string('condition_out', 30)->nullable();
            $table->string('condition_in', 30)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['inventory_loan_id', 'inventory_item_id']);
        });

        Schema::create('inventory_maintenance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->date('started_at');
            $table->date('completed_at')->nullable();
            $table->decimal('cost', 15, 2)->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_maintenance');
        Schema::dropIfExists('inventory_loan_items');
        Schema::dropIfExists('inventory_loans');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventory_categories');
        Schema::dropIfExists('transaction_attachments');
        Schema::dropIfExists('transaction_approvals');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('finance_categories');
        Schema::dropIfExists('budget_periods');
    }
};
