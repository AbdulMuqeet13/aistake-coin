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
        Schema::create('user_stakes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->foreignId('stake_id');
            $table->double('coins')->default(0);
            $table->double('total_reward')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->timestamp('last_profit_date')->nullable();
            $table->integer('profit_cycles_done')->default(0);
            $table->enum('reward_status', ['pending', 'completed', 'withdrawn'])->default('pending');
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_stakes');
    }
};
