<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();

            // Basic identity
            $table->string('code')->unique()->index();     // Kode unik supplier
            $table->string('name')->index();               // Nama supplier

            // Status & classification
            $table->enum('status', ['active', 'inactive'])->default('active');

            // Audit
            $table->timestamps();
        });

        // Trigram index for fast searching by name (PostgreSQL only)
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm;');
        DB::statement('CREATE INDEX suppliers_name_trgm_idx ON suppliers USING gin (name gin_trgm_ops);');
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
