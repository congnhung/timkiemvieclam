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
        if (!Schema::hasTable('mbti_questions')) {
            Schema::create('mbti_questions', function (Blueprint $table) {
                $table->id();
                $table->string('axis', 10); // EI, SN, TF, JP
                $table->text('question');
                $table->text('option_a_text');
                $table->string('option_a_value', 10); // E, S, T, J
                $table->text('option_b_text');
                $table->string('option_b_value', 10); // I, N, F, P
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mbti_questions');
    }
};
