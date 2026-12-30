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
        Schema::create('Client', function (Blueprint $table) {
            $table->id();
            $table->integer('code')->unique();
            $table->string('name', 100);
            $table->string('address1', 100);
            $table->string('address2', 100)->nullable();
            $table->string('town', 60);
            $table->string('postalCode', 8);
            $table->string('nif', 20);
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Client');
    }
};
