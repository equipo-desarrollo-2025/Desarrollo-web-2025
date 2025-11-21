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
        Schema::create('dependency_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dependency_id')->constrained()->nullable()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()-> nullable()->cascadeOnDelete();
            $table->boolean('es_actual')->default(true);
            $table->timestamps();
        });
    }

    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dependency_users');
    }
};
