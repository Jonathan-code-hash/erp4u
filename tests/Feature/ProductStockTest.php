<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\Product;
use App\Models\TaxRate;
use App\Models\UnitMeasure;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_store_saves_initial_stock(): void
    {
        Family::create(['family' => 'Mercearia']);
        UnitMeasure::create(['unit' => 'kg']);
        TaxRate::create([
            'taxRateCode' => 1,
            'descriptionTaxRate' => 'Normal',
            'taxRate' => 23,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('product.store'), [
                'code' => '5600000000001',
                'description' => 'Arroz',
                'product_family' => 'Mercearia',
                'product_unit' => 'kg',
                'taxRateCode_Product' => 1,
                'quantity' => 25,
                'salePrice' => 12.50,
            ])
            ->assertRedirect(route('product.all'));

        $this->assertDatabaseHas('Product', [
            'code' => '5600000000001',
            'quantity' => 25,
            'salePrice' => 12.50,
        ]);
    }

    public function test_product_update_changes_stock(): void
    {
        Family::create(['family' => 'Mercearia']);
        UnitMeasure::create(['unit' => 'kg']);
        TaxRate::create([
            'taxRateCode' => 1,
            'descriptionTaxRate' => 'Normal',
            'taxRate' => 23,
        ]);
        $product = Product::create([
            'code' => '5600000000001',
            'description' => 'Arroz',
            'family' => 'Mercearia',
            'unit' => 'kg',
            'taxRateCode' => 1,
            'quantity' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('product.update'), [
                'id' => $product->id,
                'description' => 'Arroz Branco',
                'product_family' => 'Mercearia',
                'product_unit' => 'kg',
                'taxRateCode_Product' => 1,
                'quantity' => 40,
                'salePrice' => 15,
                'remove_image' => '0',
            ])
            ->assertRedirect(route('product.all'));

        $this->assertDatabaseHas('Product', [
            'id' => $product->id,
            'quantity' => 40,
            'salePrice' => 15,
        ]);
    }
}
