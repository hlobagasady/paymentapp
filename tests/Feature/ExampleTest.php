<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ingredient;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('demo.enabled', false);

        Route::middleware(['web', 'auth', 'role:owner'])->get('/owner-only-test', fn () => response()->noContent());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_owner_can_access_owner_only_route(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        $response = $this->actingAs($owner)->get('/owner-only-test');

        $response->assertNoContent();
    }

    public function test_kasir_cannot_access_owner_only_page(): void
    {
        $kasir = User::factory()->create([
            'role' => 'kasir',
        ]);

        $this->withoutExceptionHandling();
        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('Anda tidak memiliki akses ke halaman ini.');

        $this->actingAs($kasir)->get('/owner-only-test');
    }

    public function test_transaction_reduces_ingredient_stock_and_creates_stock_log(): void
    {
        $kasir = User::factory()->create([
            'role' => 'kasir',
        ]);

        $ingredient = Ingredient::create([
            'name' => 'Ayam',
            'stock' => 10,
            'unit' => 'kg',
        ]);

        $product = Product::create([
            'name' => 'Ayam Geprek',
            'price' => 20000,
            'cost_price' => 10000,
            'stock' => 0,
            'unit' => 'porsi',
            'is_active' => true,
        ]);

        $product->ingredients()->sync([
            $ingredient->id => ['quantity' => 2],
        ]);

        $response = $this->actingAs($kasir)->post('/transactions', [
            'transaction_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'discount' => 0,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertRedirect('/transactions');
        $this->assertDatabaseHas('transactions', [
            'payment_method' => 'cash',
        ]);
        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'stock' => 4,
        ]);
        $this->assertDatabaseHas('stock_logs', [
            'ingredient_id' => $ingredient->id,
            'type' => 'out',
            'quantity_before' => 10,
            'quantity_change' => -6,
            'quantity_after' => 4,
        ]);
    }

    public function test_owner_can_restock_ingredient_and_create_in_log(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        $ingredient = Ingredient::create([
            'name' => 'Teh',
            'stock' => 5,
            'unit' => 'kg',
        ]);

        $response = $this->actingAs($owner)->post("/ingredients/{$ingredient->id}/restock", [
            'quantity' => 3,
            'notes' => 'Belanja pagi',
        ]);

        $response->assertRedirect('/ingredients');
        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'stock' => 8,
        ]);
        $this->assertDatabaseHas('stock_logs', [
            'ingredient_id' => $ingredient->id,
            'type' => 'in',
            'quantity_before' => 5,
            'quantity_change' => 3,
            'quantity_after' => 8,
            'notes' => 'Belanja pagi',
        ]);
    }

    public function test_qris_transaction_starts_pending_and_can_be_confirmed(): void
    {
        $kasir = User::factory()->create([
            'role' => 'kasir',
        ]);

        $ingredient = Ingredient::create([
            'name' => 'Beras',
            'stock' => 10,
            'unit' => 'kg',
        ]);

        $product = Product::create([
            'name' => 'Nasgor',
            'price' => 25000,
            'cost_price' => 12000,
            'unit' => 'porsi',
            'is_active' => true,
        ]);

        $product->ingredients()->sync([
            $ingredient->id => ['quantity' => 1],
        ]);

        $response = $this->actingAs($kasir)->post('/transactions', [
            'transaction_date' => now()->toDateString(),
            'payment_method' => 'qris',
            'discount' => 0,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect('/transactions');

        $transaction = Transaction::query()->latest('id')->first();

        $this->assertSame('pending', $transaction->payment_status);
        $this->assertNull($transaction->paid_at);

        $confirmResponse = $this->actingAs($kasir)->post("/transactions/{$transaction->id}/confirm-payment");

        $confirmResponse->assertRedirect("/transactions/{$transaction->id}");
        $transaction->refresh();

        $this->assertSame('paid', $transaction->payment_status);
        $this->assertNotNull($transaction->paid_at);
    }

    public function test_owner_can_export_report_as_excel_file(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        $response = $this->actingAs($owner)->get('/reports/export/excel');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('content-disposition');
    }

    public function test_owner_can_manage_expense_categories(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        $createResponse = $this->actingAs($owner)->post('/expense-categories', [
            'name' => 'Maintenance',
        ]);

        $createResponse->assertRedirect('/expense-categories');
        $this->assertDatabaseHas('expense_categories', [
            'name' => 'Maintenance',
        ]);

        $category = ExpenseCategory::where('name', 'Maintenance')->firstOrFail();

        $updateResponse = $this->actingAs($owner)->put("/expense-categories/{$category->id}", [
            'name' => 'Maintenance Outlet',
        ]);

        $updateResponse->assertRedirect('/expense-categories');
        $this->assertDatabaseHas('expense_categories', [
            'id' => $category->id,
            'name' => 'Maintenance Outlet',
        ]);
    }

    public function test_demo_mode_blocks_full_version_routes(): void
    {
        config()->set('demo.enabled', true);

        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        $response = $this->actingAs($owner)->get('/expenses');

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('error');
    }

}
