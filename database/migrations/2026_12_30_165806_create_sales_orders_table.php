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
        Schema::create('SalesOrderC', function (Blueprint $table) {
            $table->id();
            $table->integer('sONumber')->unique();
            $table->integer('clientCode');
            $table->date('sODate');
            $table->text('sOObservation')->nullable();
            $table->decimal('financialDiscount', 14, 2)->default(0);
            $table->decimal('totalNet', 14, 2)->default(0);
            $table->decimal('totalTax', 14, 2)->default(0);
            $table->decimal('totalGross', 14, 2)->default(0);
            $table->tinyInteger('status')->default(0)->comment('0 = Rascunho, 1 = Confirmada');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('SalesOrderD', function (Blueprint $table) {
            $table->id();
            $table->integer('sONumber')->index();
            $table->string('productCode', 21);
            $table->string('productFamily', 25)->nullable();
            $table->string('productUnit', 25)->nullable();
            $table->integer('taxRateCode');
            $table->decimal('taxRate', 5, 2)->nullable();
            $table->decimal('quantity', 12, 3);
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
        Schema::dropIfExists('SalesOrderD');
        Schema::dropIfExists('SalesOrderC');
    }
};
