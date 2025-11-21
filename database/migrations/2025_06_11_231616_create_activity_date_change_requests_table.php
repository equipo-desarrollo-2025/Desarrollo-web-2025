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
        Schema::create('activity_date_change_requests', function (Blueprint $table) {
            $table->id();
    $table->foreignId('activity_id')->constrained()->onDelete('cascade');
    $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
    $table->date('current_due_date');
    $table->date('proposed_due_date');
    $table->text('reason');
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
    $table->timestamp('reviewed_at')->nullable();
    $table->text('review_notes')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_date_change_requests');
    }
};
