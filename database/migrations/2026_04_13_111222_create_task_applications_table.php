<?php

use App\Enums\ApplicationStatus;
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
        Schema::create('task_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('freelancer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('proposed_amount', 10, 2);
            $table->integer('proposed_duration_days');
            $table->text('cover_letter');
            $table->string('status')->default(ApplicationStatus::Pending);
            $table->text('completion_note')->nullable();
            $table->integer('extension_days')->nullable();
            $table->text('extension_reason')->nullable();
            $table->timestamps();
            $table->unique(['task_id', 'freelancer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_applications');
    }
};
