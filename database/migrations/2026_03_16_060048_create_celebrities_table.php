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
        Schema::create('celebrities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique(); // e.g., 'keanu-reeves'
            $table->string('profession'); // e.g., 'Actor / Philanthropist'
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->text('biography'); // The main long-form story
            $table->string('profile_image')->nullable();
            $table->boolean('is_featured')->default(false); // To show on homepage
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('celebrities');
    }
};
