<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $stockService = app(StockService::class);

        Transaction::query()->delete();
        Expense::query()->delete();
        ExpenseCategory::query()->delete();
        Product::withTrashed()->forceDelete();
        Ingredient::query()->delete();

        User::updateOrCreate(
            ['email' => 'owner@kasirfnb.test'],
            [
                'name' => 'Owner Demo',
                'role' => 'owner',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@kasirfnb.test'],
            [
                'name' => 'Kasir Demo',
                'role' => 'kasir',
                'password' => Hash::make('password'),
            ]
        );

        foreach (Expense::DEFAULT_CATEGORIES as $name) {
            ExpenseCategory::create(['name' => $name]);
        }

        $products = collect([
            ['name' => 'Nasi Goreng Spesial', 'price' => 25000, 'cost_price' => 12000, 'category' => 'Makanan', 'sku' => 'MKN-001', 'unit' => 'porsi'],
            ['name' => 'Mie Ayam Bakso', 'price' => 20000, 'cost_price' => 9000, 'category' => 'Makanan', 'sku' => 'MKN-002', 'unit' => 'porsi'],
            ['name' => 'Ayam Geprek', 'price' => 22000, 'cost_price' => 10000, 'category' => 'Makanan', 'sku' => 'MKN-003', 'unit' => 'porsi'],
            ['name' => 'Soto Ayam', 'price' => 18000, 'cost_price' => 8500, 'category' => 'Makanan', 'sku' => 'MKN-004', 'unit' => 'mangkuk'],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'cost_price' => 1500, 'category' => 'Minuman', 'sku' => 'MNM-001', 'unit' => 'gelas'],
            ['name' => 'Es Jeruk', 'price' => 8000, 'cost_price' => 3000, 'category' => 'Minuman', 'sku' => 'MNM-002', 'unit' => 'gelas'],
            ['name' => 'Kopi Susu', 'price' => 12000, 'cost_price' => 4500, 'category' => 'Minuman', 'sku' => 'MNM-003', 'unit' => 'gelas'],
            ['name' => 'Jus Alpukat', 'price' => 15000, 'cost_price' => 7000, 'category' => 'Minuman', 'sku' => 'MNM-004', 'unit' => 'gelas'],
            ['name' => 'Pisang Goreng', 'price' => 8000, 'cost_price' => 3000, 'category' => 'Snack', 'sku' => 'SNK-001', 'unit' => 'porsi'],
            ['name' => 'Tempe Mendoan', 'price' => 7000, 'cost_price' => 2500, 'category' => 'Snack', 'sku' => 'SNK-002', 'unit' => 'porsi'],
            ['name' => 'Roti Bakar Cokelat', 'price' => 14000, 'cost_price' => 6000, 'category' => 'Snack', 'sku' => 'SNK-003', 'unit' => 'porsi'],
            ['name' => 'Air Mineral', 'price' => 4000, 'cost_price' => 1200, 'category' => 'Minuman', 'sku' => 'MNM-005', 'unit' => 'botol'],
        ])->map(fn (array $product) => Product::create($product + ['is_active' => true]));

        $ingredients = collect([
            ['name' => 'Beras', 'stock' => 120, 'unit' => 'kg'],
            ['name' => 'Ayam Fillet', 'stock' => 80, 'unit' => 'kg'],
            ['name' => 'Bakso', 'stock' => 1200, 'unit' => 'pcs'],
            ['name' => 'Mie Kuning', 'stock' => 90, 'unit' => 'kg'],
            ['name' => 'Teh', 'stock' => 12, 'unit' => 'kg'],
            ['name' => 'Jeruk', 'stock' => 500, 'unit' => 'pcs'],
            ['name' => 'Kopi', 'stock' => 12, 'unit' => 'kg'],
            ['name' => 'Susu', 'stock' => 120, 'unit' => 'liter'],
            ['name' => 'Alpukat', 'stock' => 280, 'unit' => 'pcs'],
            ['name' => 'Minyak Goreng', 'stock' => 80, 'unit' => 'liter'],
            ['name' => 'Pisang', 'stock' => 450, 'unit' => 'pcs'],
            ['name' => 'Tempe', 'stock' => 150, 'unit' => 'papan'],
            ['name' => 'Roti Tawar', 'stock' => 120, 'unit' => 'bungkus'],
            ['name' => 'Air Mineral', 'stock' => 320, 'unit' => 'botol'],
        ])->mapWithKeys(function (array $ingredient) use ($stockService) {
            $initialStock = $ingredient['stock'];
            $model = Ingredient::create([
                'name' => $ingredient['name'],
                'stock' => 0,
                'unit' => $ingredient['unit'],
            ]);

            $stockService->recordAdjustment($model, (float) $initialStock, notes: 'Stok awal demo');

            return [
                $ingredient['name'] => $model->fresh(),
            ];
        });

        $recipeMap = [
            'Nasi Goreng Spesial' => [
                ['ingredient' => 'Beras', 'quantity' => 0.25],
                ['ingredient' => 'Ayam Fillet', 'quantity' => 0.12],
                ['ingredient' => 'Minyak Goreng', 'quantity' => 0.02],
            ],
            'Mie Ayam Bakso' => [
                ['ingredient' => 'Mie Kuning', 'quantity' => 0.18],
                ['ingredient' => 'Ayam Fillet', 'quantity' => 0.08],
                ['ingredient' => 'Bakso', 'quantity' => 3],
            ],
            'Ayam Geprek' => [
                ['ingredient' => 'Ayam Fillet', 'quantity' => 0.15],
                ['ingredient' => 'Minyak Goreng', 'quantity' => 0.03],
            ],
            'Soto Ayam' => [
                ['ingredient' => 'Ayam Fillet', 'quantity' => 0.1],
                ['ingredient' => 'Beras', 'quantity' => 0.1],
            ],
            'Es Teh Manis' => [
                ['ingredient' => 'Teh', 'quantity' => 0.01],
            ],
            'Es Jeruk' => [
                ['ingredient' => 'Jeruk', 'quantity' => 2],
            ],
            'Kopi Susu' => [
                ['ingredient' => 'Kopi', 'quantity' => 0.02],
                ['ingredient' => 'Susu', 'quantity' => 0.12],
            ],
            'Jus Alpukat' => [
                ['ingredient' => 'Alpukat', 'quantity' => 1],
                ['ingredient' => 'Susu', 'quantity' => 0.05],
            ],
            'Pisang Goreng' => [
                ['ingredient' => 'Pisang', 'quantity' => 3],
                ['ingredient' => 'Minyak Goreng', 'quantity' => 0.03],
            ],
            'Tempe Mendoan' => [
                ['ingredient' => 'Tempe', 'quantity' => 0.25],
                ['ingredient' => 'Minyak Goreng', 'quantity' => 0.02],
            ],
            'Roti Bakar Cokelat' => [
                ['ingredient' => 'Roti Tawar', 'quantity' => 0.2],
                ['ingredient' => 'Susu', 'quantity' => 0.03],
            ],
            'Air Mineral' => [
                ['ingredient' => 'Air Mineral', 'quantity' => 1],
            ],
        ];

        $products->each(function (Product $product) use ($recipeMap, $ingredients) {
            $recipes = collect($recipeMap[$product->name] ?? [])
                ->mapWithKeys(function (array $recipe) use ($ingredients) {
                    $ingredient = $ingredients[$recipe['ingredient']];

                    return [
                        $ingredient->id => ['quantity' => $recipe['quantity']],
                    ];
                })
                ->all();

            $product->ingredients()->sync($recipes);
        });

        $expenseTemplates = [
            ['category' => 'Bahan Baku', 'description' => 'Belanja bahan baku harian', 'range' => [80000, 220000]],
            ['category' => 'Operasional', 'description' => 'Gas, tisu, dan kemasan', 'range' => [30000, 90000]],
            ['category' => 'Listrik & Air', 'description' => 'Top up listrik dan air', 'range' => [20000, 60000]],
            ['category' => 'Transportasi', 'description' => 'Ongkos belanja ke supplier', 'range' => [15000, 40000]],
        ];

        $paymentMethods = ['cash', 'transfer', 'qris'];

        $customerNames = ['Andi', 'Budi', 'Citra', 'Dewi'];

        foreach (range(13, 0) as $dayOffset) {
            $date = Carbon::today()->subDays($dayOffset);
            $transactionCount = rand(4, 10);

            foreach (range(1, $transactionCount) as $sequence) {
                $pickedProducts = $products->random(rand(1, 4));
                $items = [];
                $stockItems = collect();
                $subtotal = 0;

                foreach ($pickedProducts as $product) {
                    $qty = rand(1, 3);
                    $lineSubtotal = $qty * (float) $product->price;
                    $subtotal += $lineSubtotal;

                    $items[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $lineSubtotal,
                    ];

                    $stockItems->push([
                        'product' => $product,
                        'quantity' => $qty,
                    ]);
                }

                $discount = rand(0, 2) === 0 ? rand(1, 3) * 1000 : 0;
                $transaction = Transaction::create([
                    'invoice_number' => sprintf('INV-%s-%04d', $date->format('Ymd'), $sequence),
                    'transaction_date' => $date->toDateString(),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => max(0, $subtotal - $discount),
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'payment_status' => rand(0, 4) === 0 ? 'pending' : 'paid',
                    'paid_at' => now(),
                    'customer_name' => rand(0, 1) ? $customerNames[array_rand($customerNames)] : null,
                ]);

                if ($transaction->payment_status === 'pending') {
                    $transaction->update(['paid_at' => null]);
                }

                $transaction->items()->createMany($items);
                $stockService->deductForTransactionItems($stockItems, $transaction, 'Seed transaksi '.$transaction->invoice_number);
            }

            shuffle($expenseTemplates);
            foreach (array_slice($expenseTemplates, 0, rand(1, 3)) as $index => $template) {
                Expense::create([
                    'expense_date' => $date->toDateString(),
                    'category' => $template['category'],
                    'description' => $template['description'],
                    'amount' => rand((int) ($template['range'][0] / 1000), (int) ($template['range'][1] / 1000)) * 1000,
                    'payment_method' => rand(0, 1) ? 'cash' : 'transfer',
                    'reference_number' => sprintf('EXP-%s-%02d', $date->format('Ymd'), $index + 1),
                ]);
            }
        }

        $this->command->info('Demo user login: owner@kasirfnb.test / password');
        $this->command->info('Demo user login: kasir@kasirfnb.test / password');
        $this->command->info('Produk, transaksi, dan pengeluaran dummy berhasil dibuat.');
    }
}

