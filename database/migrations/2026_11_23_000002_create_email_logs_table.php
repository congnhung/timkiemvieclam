<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_application_id')->nullable();
                $table->unsignedBigInteger('interview_id')->nullable();
                $table->unsignedBigInteger('sender_id')->nullable();
                $table->unsignedBigInteger('recipient_id')->nullable();
                $table->string('recipient_email', 191);
                $table->string('event_type', 50)->default('interview');
                $table->unsignedTinyInteger('round_number')->nullable();
                $table->string('subject', 255);
                $table->text('body_summary')->nullable();
                $table->string('status', 20)->default('sent');
                $table->text('error_message')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();

                $table->index(['job_application_id', 'created_at']);
                $table->index(['recipient_id', 'created_at']);
                $table->index('status');

                $table->foreign('job_application_id')
                    ->references('id')->on('job_applications')
                    ->onDelete('set null');
                $table->foreign('interview_id')
                    ->references('id')->on('interviews')
                    ->onDelete('set null');
                $table->foreign('sender_id')
                    ->references('id')->on('users')
                    ->onDelete('set null');
                $table->foreign('recipient_id')
                    ->references('id')->on('users')
                    ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
