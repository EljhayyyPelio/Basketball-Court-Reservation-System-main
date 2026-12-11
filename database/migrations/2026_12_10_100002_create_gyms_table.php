<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gyms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); // the owner/admin of this gym
            $table->string('name');
            $table->string('address');
            $table->string('contact_number', 50)->nullable();
            $table->text('description')->nullable();
            $table->string('opening_time', 5)->default('06:00');
            $table->string('closing_time', 5)->default('22:00');
            $table->string('status')->default('pending'); // pending, approved, suspended
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gyms');
    }
};
