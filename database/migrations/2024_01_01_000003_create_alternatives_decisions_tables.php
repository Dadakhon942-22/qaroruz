<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Alternatives (local and foreign cases)
        Schema::create('alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('title_uz');
            $table->string('title_ru');
            $table->string('title_en');
            $table->text('description_uz')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->enum('type', ['local', 'foreign'])->default('local');
            $table->string('country')->nullable(); // For foreign cases
            $table->string('region')->nullable();  // For local cases
            $table->year('year')->nullable();
            $table->string('source_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        // Alternative-Criteria scores
        Schema::create('alternative_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alternative_id');
            $table->unsignedBigInteger('criteria_id');
            $table->decimal('score', 10, 4)->default(0);
            $table->text('justification')->nullable();
            $table->unsignedBigInteger('scored_by')->nullable();
            $table->foreign('alternative_id')->references('id')->on('alternatives')->cascadeOnDelete();
            $table->foreign('criteria_id')->references('id')->on('criteria')->cascadeOnDelete();
            $table->foreign('scored_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        // Decision sessions
        Schema::create('decision_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title_uz');
            $table->string('title_ru');
            $table->string('title_en');
            $table->text('description')->nullable();
            $table->enum('method', ['ahp', 'topsis', 'combined'])->default('ahp');
            $table->enum('status', ['draft', 'in_progress', 'expert_review', 'approved', 'rejected'])->default('draft');
            $table->json('ahp_matrix')->nullable();
            $table->json('topsis_results')->nullable();
            $table->json('final_rankings')->nullable();
            $table->decimal('consistency_ratio', 8, 4)->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        // Session alternatives (which alternatives are in this session)
        Schema::create('session_alternatives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('alternative_id');
            $table->decimal('final_score', 10, 6)->nullable();
            $table->integer('rank')->nullable();
            $table->foreign('session_id')->references('id')->on('decision_sessions')->cascadeOnDelete();
            $table->foreign('alternative_id')->references('id')->on('alternatives')->cascadeOnDelete();
        });

        // Workflow log
        Schema::create('workflow_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('user_id');
            $table->string('from_status');
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->foreign('session_id')->references('id')->on('decision_sessions')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_logs');
        Schema::dropIfExists('session_alternatives');
        Schema::dropIfExists('decision_sessions');
        Schema::dropIfExists('alternative_scores');
        Schema::dropIfExists('alternatives');
    }
};
