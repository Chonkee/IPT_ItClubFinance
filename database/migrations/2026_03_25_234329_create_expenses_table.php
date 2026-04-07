<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['supplies', 'event', 'misc']);
            $table->decimal('amount', 10, 2);
            $table->text('description');
            $table->string('receipt_no')->unique()->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->date('expense_date');
            $table->timestamps();

            $table->foreignId('budget_id')->nullable()->constrained('budgets')->onDelete('cascade');

            $table->index(['category', 'expense_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
