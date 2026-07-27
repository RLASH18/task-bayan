<?php

use App\Enums\AiModerationStatus;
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
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('ai_moderation_status')->default(AiModerationStatus::Pending)->after('status');
            $table->text('ai_moderation_notes')->nullable()->after('ai_moderation_status');
            $table->text('rejection_reason')->nullable()->after('ai_moderation_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['ai_moderation_status', 'ai_moderation_notes', 'rejection_reason']);
        });
    }
};
