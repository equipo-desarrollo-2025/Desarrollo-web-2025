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
        Schema::create('activities', function (Blueprint $table) {
            $table->id(); // Equivalent to INT AUTO_INCREMENT PRIMARY KEY
            
            $table->unsignedInteger('activity_number')->nullable();
            $table->text('task');
            $table->text('indicator')->nullable();  
            $table->text('goal')->nullable();
            $table->boolean('pa_articulation')->default(false);
            $table->boolean('pmpa_articulation')->default(false);
            $table->boolean('pma_articulation')->default(false);
            $table->boolean('lc_articulation')->default(false);
            $table->boolean('other_articulation')->default(false);
            $table->text('articulation_description')->nullable();
            $table->text('stakeholders')->nullable();
            $table->text('resources')->nullable();
            $table->date('start_date')->nullable();
            $table->date('estimated_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->json('evidences')->nullable();
            $table->enum('status', ['DRAFT', 'UNDER_REVIEW', 'APPROVED', 'FINISHED'])->default('DRAFT');       
            $table->foreignId('work_plan_id')->constrained('work_plans')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
