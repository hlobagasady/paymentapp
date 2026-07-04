<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        $defaults = [
            'Bahan Baku',
            'Operasional',
            'Gaji & Upah',
            'Sewa',
            'Listrik & Air',
            'Peralatan',
            'Marketing',
            'Transportasi',
            'Lain-lain',
        ];

        foreach ($defaults as $name) {
            DB::table('expense_categories')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
