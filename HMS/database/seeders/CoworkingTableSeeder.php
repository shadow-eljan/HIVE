<?php

namespace Database\Seeders;

use App\Models\CoworkingTable;
use Illuminate\Database\Seeder;

class CoworkingTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['T1', 'T2', 'T3', 'T4', 'T5'] as $number) {
            $table = CoworkingTable::updateOrCreate(['table_number' => $number]);

            for ($i = 1; $i <= 6; $i++) {
                $table->seats()->updateOrCreate(['seat_number' => $i]);
            }
        }
    }
}
