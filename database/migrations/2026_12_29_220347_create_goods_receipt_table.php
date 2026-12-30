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
        Schema::create('GoodsReceiptC', function (Blueprint $table) {
            $table->id();
            $table->integer('grNumber')->unique();
            $table->integer('supplierCode');
            $table->date('grDate');
            $table->string('deliveryNote', 30)->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();
        });
        Schema::create('GoodsReceiptD', function (Blueprint $table) {
            $table->id();
            $table->integer('grNumber')->index();
            $table->foreignId('poLineId')->constrained('PurchaseOrderD');
            $table->decimal('quantity', 12, 3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('GoodsReceiptD');
        Schema::dropIfExists('GoodsReceiptC');
    }
};
