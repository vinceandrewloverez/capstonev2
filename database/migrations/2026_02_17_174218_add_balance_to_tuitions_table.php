<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tuitions', function (Blueprint $table) {
        $table->decimal('amount', 10, 2);
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->string('payment_method');
        $table->string('reference_number')->nullable();
        $table->string('payment_proof')->nullable();
        // If you want to cache the snapshot balance:
        $table->decimal('remaining_balance_snapshot', 10, 2)->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tuitions', function (Blueprint $table) {
            //
        });
    }
};
