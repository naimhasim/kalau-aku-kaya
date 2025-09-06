<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Distribution;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert assets
        $assets = [
            [
                'name' => 'Amanah Saham Bumiputera', 
                'type' => 'FIXED_ETF', 
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Amanah Hartanah Bumiputera', 
                'type' => 'FIXED_ETF', 
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        DB::table('assets')->insert($assets);

        // Get asset IDs for creating distributions
        $asb = DB::table('assets')->where('name', 'Amanah Saham Bumiputera')->first();
        $ahb = DB::table('assets')->where('name', 'Amanah Hartanah Bumiputera')->first();

        // Insert distributions for financial end year 2024-12-31, distribution date 2025-01-01
        DB::table('distributions')->insert([
         
            // Amanah Saham Bumiputera - Income
            [
                'asset_id' => $asb->id,
                'type' => 'INCOME',
                'rate' => 5.50,
                'distribution_date' => '2025-01-01',
                'financial_end_date' => '2024-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'asset_id' => $asb->id,
                'type' => 'BONUS',
                'rate' => 0.25,
                'distribution_date' => '2025-01-01',
                'financial_end_date' => '2024-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            
            // Amanah Hartanah Bumiputera - Income
            [
                'asset_id' => $ahb->id,
                'type' => 'INCOME',
                'rate' => 2.25,
                'distribution_date' => '2024-09-30',
                'financial_end_date' => '2024-09-30',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'asset_id' => $ahb->id,
                'type' => 'BONUS',
                'rate' => 0.25,
                'distribution_date' => '2024-09-30',
                'financial_end_date' => '2024-09-30',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'asset_id' => $ahb->id,
                'type' => 'INCOME',
                'rate' => 0.30,
                'distribution_date' => '2024-03-31',
                'financial_end_date' => '2024-03-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'asset_id' => $ahb->id,
                'type' => 'BONUS',
                'rate' => 2.20,
                'distribution_date' => '2024-03-31',
                'financial_end_date' => '2024-03-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
