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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');            
            
            $table->decimal('principal_value', 15, 2)->default(0)->notNull();
            $table->decimal('dividend_value', 15, 2)->default(0)->notNull();
            $table->decimal('investment_value', 15, 2)->default(0)->notNull();

            $table->string('currency', 3)->default('MYR')->notNull();
            
            $table->foreignId('asset_id')->constrained('assets');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
