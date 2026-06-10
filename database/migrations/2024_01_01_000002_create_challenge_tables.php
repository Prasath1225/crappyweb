<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_categories', function (Blueprint $table) {
            $table->id();
            $table->string('owasp_id', 10);       // A01, A02, ...
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('icon')->default('bi-shield-exclamation');
            $table->string('color')->default('danger');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('challenge_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('difficulty')->default('easy'); // easy|medium|hard
            $table->text('scenario')->nullable();
            $table->longText('learn_content')->nullable();
            $table->longText('why_test_content')->nullable();
            $table->longText('vapt_methodology')->nullable();
            $table->longText('evidence_guidance')->nullable();
            $table->string('flag_static')->nullable();
            $table->boolean('flag_dynamic')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('owasp_cheatsheet_url')->nullable();
            $table->string('cwe_url')->nullable();
            $table->string('portswigger_url')->nullable();
            $table->timestamps();
        });

        Schema::create('challenge_hints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('tier');    // 1=nudge, 2=bigger, 3=near-solution
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('challenge_explanations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->text('root_cause');
            $table->longText('technical_detail');
            $table->text('impact');
            $table->text('detection_methodology');
            $table->timestamps();
        });

        Schema::create('challenge_remediations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->longText('vulnerable_code');
            $table->longText('secure_code');
            $table->longText('secure_practices');
            $table->timestamps();
        });

        Schema::create('challenge_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->string('flag_submitted')->nullable();
            $table->timestamp('solved_at')->nullable();
            $table->string('security_level')->default('low');
            $table->timestamps();
            $table->unique(['user_id', 'challenge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_progress');
        Schema::dropIfExists('challenge_remediations');
        Schema::dropIfExists('challenge_explanations');
        Schema::dropIfExists('challenge_hints');
        Schema::dropIfExists('challenges');
        Schema::dropIfExists('challenge_categories');
    }
};
