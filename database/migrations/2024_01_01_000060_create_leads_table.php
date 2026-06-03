<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['club_signup', 'franchise', 'feedback', 'vacancy']);
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->foreignId('club_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message')->nullable();
            $table->json('meta')->nullable();
            $table->enum('status', ['new', 'processing', 'done', 'rejected'])->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
