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
        Schema::create(
            'notifications',
            function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->nullable()->constrained()->onDelete('set null');
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // A quién notificar
                $table->string('type'); // 'due_soon' o 'overdue'
                $table->text('message');
                $table->boolean('read')->default(false);
                $table->timestamps();

            });
        }
            


                /**
                 * Reverse the migrations.
                 */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
