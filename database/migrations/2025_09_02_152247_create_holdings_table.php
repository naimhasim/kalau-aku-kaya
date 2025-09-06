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
        Schema::create('holdings', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 15, 2)->default(0)->notNull();
            // $table->date('month_year'); // 2023-01-01, 2023-02-01, 2023-03-01...
            $table->unsignedTinyInteger('month')->comment('1 until 12');
            $table->unsignedSmallInteger('year')->comment('valid year');
            $table->foreignId('account_id')->constrained('accounts');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holdings');
    }
};
