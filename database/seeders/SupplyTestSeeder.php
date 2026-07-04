<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Staff;
use App\Models\Supply;
use App\Models\SupplyBatch;
use App\Models\TransactionLog;
use App\Models\UnitMeasurement;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupplyTestSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::create(['category' => 'Office Supplies']);
        $unit = UnitMeasurement::create(['unit_measurement' => 'Box']);
        $user = User::create(['email' => 'test@example.com']);

        $supply = Supply::create([
            'category' => $category->id,
            'name' => 'Ballpen',
            'brand_id' => 1,
            'unit_id' => $unit->id,
            'description' => 'Blue ink ballpen',
            'has_expiration_date' => 'N',
            'created_by' => $user->id,
        ]);

        $batch = SupplyBatch::create([
            'supply_id' => $supply->id,
            'batch_id' => 'BATCH001',
            'quantity_received' => 100,
            'quantity_remaining' => 100,
            'expiration_date' => now()->addYear(),
        ]);

        $staff = Staff::create([
            'name' => 'Jane Doe',
            'position' => 1,
            'library_section_id' => 1,
            'created_by' => $user->id,
        ]);

        TransactionLog::create([
            'transaction_no' => 'TXN001',
            'supply_batch_id' => $batch->id,
            'transaction_type' => 'Stock In',
            'quantity' => 50,
            'issued_to' => $staff->id,
            'issued_by' => $staff->id,
            'created_by' => $user->id,
        ]);
    }
}
