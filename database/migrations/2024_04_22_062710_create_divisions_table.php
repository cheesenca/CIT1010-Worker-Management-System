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
        Schema::create('divisions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('division_code', 3)->unique();
            $table->string('division_name')->unique();
            $table->string('head_division');
            $table->string('contact_info', 10)->unique();
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void 
    {
        Schema::dropIfExists('divisions');
    }
};
