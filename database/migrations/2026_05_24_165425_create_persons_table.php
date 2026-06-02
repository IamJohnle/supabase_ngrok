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
        Schema::create('persons', function (Blueprint $table) {
            // Equivalent to BIGSERIAL PRIMARY KEY in PostgreSQL
            $table->id();

            // Equivalent to VARCHAR(255) NOT NULL
            $table->string('full_name', 255);

            // Equivalent to INT (nullable)
            $table->integer('age')->nullable();

            // Equivalent to VARCHAR(50) (nullable)
            $table->string('gender', 50)->nullable();

            // Equivalent to VARCHAR(255) UNIQUE NOT NULL
            $table->string('email', 255)->unique();

            // Equivalent to VARCHAR(50) (nullable)
            $table->string('phone', 50)->nullable();

            // Equivalent to TEXT (nullable)
            $table->text('address')->nullable();

            // Equivalent to TEXT (nullable)
            $table->text('avatar_url')->nullable();

            // Equivalent to TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persons');
    }
};
