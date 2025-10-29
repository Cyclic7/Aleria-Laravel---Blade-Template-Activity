<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 🔹 Creates the 'pages' table in the database
        Schema::create('pages', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)
            $table->string('title')->unique(); // Unique page title (Home, About, etc.)
            $table->text('content'); // Page body text
            $table->timestamps(); // Created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
