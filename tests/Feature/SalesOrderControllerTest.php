<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Product;
use App\Models\SalesOrderC;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesOrderControllerTest extends TestCase
{
    use RefreshDatabase;

    private function createSaleData(float $stock = 10): array
    {
        $taxRate = TaxRate::create([
            'taxRateCode' => 1,
            'descriptionTaxRate' => 'Normal',
            'taxRate' => 23,
        ]);
        $client = Client::create([
            'code' => 1001,
            'name' => 'Cliente Principal',
            'address1' => 'Rua do Comércio',
            'town' => 'Lisboa',
            'postalCode' => '1000-001',
            'nif' => '500000001',
        ]);
        $product = Product::create([
            'code' => 'ARROZ001',
            'description' => 'Arroz',
            'family' => 'Mercearia',
            'unit' => 'kg',
            'taxRateCode' => $taxRate->taxRateCode,
            'quantity' => $stock,
            'salePrice' => 5,
        ]);

        return [$client, $product];
    }

    public function test_sales_order_store_creates_draft_and_lines(): void
    {
        [$client, $product] = $this->createSaleData();

        $this->actingAs(User::factory()->create())
            ->post(route('salesOrder.store'), [
                'sODate' => '2026-12-30',
                'clientCode' => $client->code,
                'financialDiscount' => 1,
                'lines' => [
                    [
                        'productCode' => $product->code,
                        'quantity' => 2,
                        'unitPrice' => 999,
                    ],
                ],
            ])
            ->assertRedirect(route('salesOrder.all'));

        $this->assertDatabaseHas('SalesOrderC', [
            'clientCode' => $client->code,
            'status' => 0,
            'totalNet' => 10,
            'totalTax' => 2.30,
            'totalGross' => 11.30,
        ]);
        $this->assertDatabaseHas('SalesOrderD', [
            'productCode' => $product->code,
            'quantity' => 2,
            'unitPrice' => 5,
            'status' => 0,
        ]);
    }

    public function test_confirmed_sales_order_decrements_stock(): void
    {
        [$client, $product] = $this->createSaleData(10);
        $salesOrder = SalesOrderC::create([
            'sONumber' => 1,
            'clientCode' => $client->code,
            'sODate' => '2026-12-30',
            'status' => 0,
        ]);
        $salesOrder->detailLines()->create([
            'productCode' => $product->code,
            'productFamily' => $product->family,
            'productUnit' => $product->unit,
            'taxRateCode' => $product->taxRateCode,
            'taxRate' => 23,
            'quantity' => 3,
            'unitPrice' => 5,
            'status' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('salesOrder.confirm', $salesOrder))
            ->assertRedirect(route('salesOrder.all'));

        $this->assertDatabaseHas('SalesOrderC', [
            'id' => $salesOrder->id,
            'status' => 1,
        ]);
        $this->assertDatabaseHas('Product', [
            'code' => $product->code,
            'quantity' => 7,
        ]);
    }

    public function test_confirmation_is_rejected_when_stock_is_insufficient(): void
    {
        [$client, $product] = $this->createSaleData(2);
        $salesOrder = SalesOrderC::create([
            'sONumber' => 1,
            'clientCode' => $client->code,
            'sODate' => '2026-12-30',
            'status' => 0,
        ]);
        $salesOrder->detailLines()->create([
            'productCode' => $product->code,
            'productFamily' => $product->family,
            'productUnit' => $product->unit,
            'taxRateCode' => $product->taxRateCode,
            'taxRate' => 23,
            'quantity' => 3,
            'unitPrice' => 5,
            'status' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('salesOrder.confirm', $salesOrder))
            ->assertRedirect(route('salesOrder.all'))
            ->assertSessionHasErrors('stock');

        $this->assertDatabaseHas('SalesOrderC', [
            'id' => $salesOrder->id,
            'status' => 0,
        ]);
        $this->assertDatabaseHas('Product', [
            'code' => $product->code,
            'quantity' => 2,
        ]);
    }

    public function test_invoice_pdf_is_not_available_for_draft(): void
    {
        [$client] = $this->createSaleData();
        $salesOrder = SalesOrderC::create([
            'sONumber' => 1,
            'clientCode' => $client->code,
            'sODate' => '2026-12-30',
            'status' => 0,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('salesOrder.pdf', $salesOrder->id))
            ->assertNotFound();
    }

    public function test_invoice_pdf_is_available_for_confirmed_order(): void
    {
        [$client, $product] = $this->createSaleData();
        $salesOrder = SalesOrderC::create([
            'sONumber' => 1,
            'clientCode' => $client->code,
            'sODate' => '2026-12-30',
            'status' => 1,
            'totalNet' => 10,
            'totalTax' => 2.30,
            'totalGross' => 12.30,
        ]);
        $salesOrder->detailLines()->create([
            'productCode' => $product->code,
            'productFamily' => $product->family,
            'productUnit' => $product->unit,
            'taxRateCode' => $product->taxRateCode,
            'taxRate' => 23,
            'quantity' => 2,
            'unitPrice' => 5,
            'status' => 1,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('salesOrder.pdf', $salesOrder->id))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
