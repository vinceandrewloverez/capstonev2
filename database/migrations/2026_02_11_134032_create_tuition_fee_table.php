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
        Schema::create('tuition_fee', function (Blueprint $table) {
            $table->id();
            $table->integer('grade_level')->unique();
            $table->decimal('tuition_fee', 10, 2);
            $table->decimal('misc_total', 10, 2);
            $table->json('breakdown')->nullable(); 
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_fee');
    }
};
