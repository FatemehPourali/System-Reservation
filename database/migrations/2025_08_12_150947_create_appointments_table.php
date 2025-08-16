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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id")->nullable();
            $table->unsignedBigInteger("consultant_id")->nullable();
            $table->unsignedBigInteger("status")->default(1)->comment("0 => canceled | 1 => reserved");
            $table->timestamp("start_time")->nullable();
            $table->timestamp("end_time")->nullable();

            $table->foreign("user_id")->on("users")->references("id")->onDelete("cascade");
            $table->foreign("consultant_id")->on("users")->references("id")->onDelete("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
