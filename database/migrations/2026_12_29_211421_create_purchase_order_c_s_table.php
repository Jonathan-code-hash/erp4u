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
        Schema::create('PurchaseOrderC', function (Blueprint $table) {
            $table->id();
            $table->integer('pONumber')->unique();
            $table->integer('supplierCode');
            $table->date('pODate');
            $table->text('pOObservation')->nullable();
            $table->decimal('financialDiscount', 14, 2)->default(0);
            $table->decimal('totalNet', 14, 2)->default(0);
            $table->decimal('totalTax', 14, 2)->default(0);
            $table->decimal('totalGross', 14, 2)->default(0);
            $table->tinyInteger('status')->default(0)->comment('0 = Pendente, 1 = Aprovado');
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
        Schema::dropIfExists('PurchaseOrderC');
    }
};
