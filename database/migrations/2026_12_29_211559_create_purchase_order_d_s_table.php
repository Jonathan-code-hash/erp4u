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
        Schema::create('PurchaseOrderD', function (Blueprint $table) {
            $table->id();
            $table->integer('pONumber')->index();
            $table->date('pODateDelivery')->nullable();
            $table->string('productCode', 21);
            $table->string('productFamily', 25)->nullable();
            $table->string('productUnit', 25)->nullable();
            $table->integer('taxRateCode');
            $table->decimal('taxRate', 5, 2)->nullable();
            $table->decimal('quantity', 12, 3);
            $table->decimal('deliveryQuantity', 12, 3)->default(0);
            $table->decimal('unitPrice', 12, 2);
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('PurchaseOrderD');
    }
};
