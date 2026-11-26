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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead');
            $table->string('company_name');
            $table->string('email');
            $table->string('phone');
            $table->string('source');
            $table->string('status')->default('new');
            $table->foreignId('assigned_to')->constrained(table: 'users', indexName:'idx_assigned_to');
            $table->foreignId('customer_code')->constrained(table: 'customers', indexName:'idx_customers_code');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
