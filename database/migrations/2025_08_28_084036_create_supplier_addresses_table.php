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
        Schema::create('supplier_addresses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_id')->constrained('suppliers');
            // Contact & address
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable()->index();
            $table->string('fax')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();

            // Finance & business info
            $table->string('tax_number')->nullable()->index(); // NPWP / VAT Number
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('payment_terms')->nullable(); // misal: Net30, COD

            // Status & classification
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_addresses');
    }
};
